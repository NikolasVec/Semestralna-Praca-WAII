<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\HttpException;

class UserController extends BaseController
{
    // Autorizacia pristupu k sprave pouzivatelov

    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        $identity = $this->user->getIdentity();

        if (!$identity instanceof User) {
            throw new HttpException(403);
        }

        $role = $identity->getRole();

        if (!in_array($role, ['admin', 'organizer'], true)) {
            throw new HttpException(403);
        }

        // Administrator ma pristup ku vsetkym nasim akciam

        if ($role === 'admin') {
            return in_array(
                $action,
                ['index', 'edit', 'save', 'add', 'create', 'delete'],
                true
            );
        }



        // Organizator vidi zoznam obsahujuci iba jeho ucet
        if ($action === 'index') {
            return true;
        }

        // Organizator moze upravit iba svoj vlastny ucet
        if (in_array($action, ['edit', 'save'], true)) {
            $id = $action === 'save'
                ? (int)$request->post('id')
                : (int)$request->get('id');

            if ($id === (int)$identity->getId()) {
                return true;
            }
        }

        throw new HttpException(403);
    }

    // Zobrazenie pouzivatelov
    public function index(Request $request): Response
    {
        $identity = $this->user->getIdentity();
        $isAdmin = $identity->getRole() === 'admin';

        if ($isAdmin) {
            // Administrator vidi vsetkych pouzivatelov
            $users = User::getAll(orderBy: 'username ASC');
        } else {
            // Organizator vidi iba svoj vlastny ucet
            $users = [];

            $currentUser = User::getOne($identity->getId());

            if ($currentUser !== null) {
                $users[] = $currentUser;
            }
        }

        return $this->html([
            'users' => $users,
            'isAdmin' => $isAdmin
        ]);
    }

// Zobrazenie formulara na vytvorenie pouzivatela
    public function add(Request $request): Response
    {
        return $this->html();
    }


// Vytvorenie noveho pouzivatelskeho uctu
    public function create(Request $request): Response
    {
        // Vytvaranie je povolene iba cez POST
        if ($request->server('REQUEST_METHOD') !== 'POST') {
            throw new HttpException(405);
        }

        $username = trim((string)$request->post('username'));
        $password = (string)($request->post('password') ?? '');
        $passwordConfirm = (string)($request->post('password_confirm') ?? '');
        $role = (string)$request->post('role');

        // Kontrola prihlasovacieho mena
        if ($username === '' || mb_strlen($username) > 50) {
            throw new HttpException(400);
        }

        // Kontrola, ci uz prihlasovacie meno existuje
        $existingUsers = User::getAll(
            'username = ?',
            [$username]
        );

        if (!empty($existingUsers)) {
            throw new HttpException(400);
        }

        // Kontrola dlzky hesla
        if (strlen($password) < 12) {
            throw new HttpException(400);
        }

        // Kontrola zhody hesiel
        if ($password !== $passwordConfirm) {
            throw new HttpException(400);
        }

        // Povolené pouzivatelske roly
        if (!in_array($role, ['admin', 'organizer'], true)) {
            throw new HttpException(400);
        }

        // Vytvorenie noveho pouzivatela
        $account = new User();

        $account->setUsername($username);

        $account->setPasswordHash(
            password_hash($password, PASSWORD_DEFAULT)
        );

        $account->setRole($role);

        // Ulozenie do databazy
        $account->save();

        // Presmerovanie na zoznam pouzivatelov
        return $this->redirect(
            $this->url('user.index')
        );
    }

    public function edit(Request $request): Response
    {
        $id = (int)$request->get('id');

        $account = User::getOne($id);

        if ($account === null) {
            throw new HttpException(404);
        }

        $identity = $this->user->getIdentity();
        $isAdmin = $identity->getRole() === 'admin';

        return $this->html([
            'account' => $account,
            'isAdmin' => $isAdmin
        ]);
    }

    public function save(Request $request): Response
    {
        if ($request->server('REQUEST_METHOD') !== 'POST') {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');
        $username = trim((string)$request->post('username'));
        $password = (string)($request->post('password') ?? '');
        $passwordConfirm = (string)($request->post('password_confirm') ?? '');


        $account = User::getOne($id);

        if ($account === null) {
            throw new HttpException(404);
        }

        $identity = $this->user->getIdentity();
        $isAdmin = $identity->getRole() === 'admin';

        // Organizator nemoze upravovat cudzi ucet
        if (!$isAdmin && $id !== (int)$identity->getId()) {
            throw new HttpException(403);
        }

        // Kontrola prihlasovacieho mena
        if ($username === '' || mb_strlen($username) > 50) {
            throw new HttpException(400);
        }

        // Kontrola duplicity prihlasovacieho mena
        $existing = User::getAll('username = ?', [$username]);

        foreach ($existing as $user) {
            if ($user->getId() !== $account->getId()) {
                throw new HttpException(400);
            }
        }

        $account->setUsername($username);


// Skontrolujeme, ci sa hesla zhoduju
        if ($password !== $passwordConfirm) {
            throw new HttpException(400);
        }

// Heslo zmenime iba vtedy, ak bolo vyplnene
        if ($password !== '') {

            // Minimalna dlzka hesla
            if (strlen($password) < 12) {
                throw new HttpException(400);
            }

            // Bezpecne zahashovanie noveho hesla
            $account->setPasswordHash(
                password_hash($password, PASSWORD_DEFAULT)
            );
        }

        // Iba admin moze menit rolu
        if ($isAdmin) {
            $role = (string)$request->post('role');

            if (!in_array($role, ['admin', 'organizer'], true)) {
                throw new HttpException(400);
            }

            $account->setRole($role);
        }

        $account->save();

        // Pri zmene vlastneho uctu vyzadujeme nove prihlasenie
        if ((int)$identity->getId() === $id) {
            $this->app->getAuthenticator()->logout();

            return $this->redirect(
                $this->url('auth.login')
            );
        }

        return $this->redirect(
            $this->url('user.index')
        );
    }


// Vymazanie pouzivatelskeho uctu
    public function delete(Request $request): Response
    {
        // Mazanie je povolene iba cez POST
        if ($request->server('REQUEST_METHOD') !== 'POST') {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');

        $account = User::getOne($id);

        if ($account === null) {
            throw new HttpException(404);
        }

        $identity = $this->user->getIdentity();

        // Administrator nemoze vymazat vlastny ucet
        if ($id === (int)$identity->getId()) {
            throw new HttpException(403);
        }

        // Kontrola posledneho administratora
        if ($account->getRole() === 'admin') {
            $admins = User::getAll('role = ?', ['admin']);

            if (count($admins) <= 1) {
                throw new HttpException(400);
            }
        }

        // Vymazanie uctu
        $account->delete();

        return $this->redirect(
            $this->url('user.index')
        );
    }


}

