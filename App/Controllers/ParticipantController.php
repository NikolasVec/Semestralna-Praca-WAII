<?php

namespace App\Controllers;

use App\Models\Participant;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\EventYear;
use App\Models\User;
use Framework\Http\HttpException;

class ParticipantController extends BaseController
{


    public function authorize(Request $request, string $action): bool
    {
        // Kontrola prihlasenia
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        // Ziskanie identity prihlaseneho pouzivatela
        $identity = $this->user->getIdentity();

        if (!$identity instanceof User) {
            throw new HttpException(403);
        }

        // Zistenie roly prihlaseneho pouzivatela
        $role = $identity->getRole();

        // Administrator ma pristup ku vsetkym akciam
        if ($role === 'admin') {
            return true;
        }

        // Organizator moze iba zobrazovat ucastnikov
        if ($role === 'organizer' && $action === 'index') {
            return true;
        }

        // Ostatne operacie su zakazane
        throw new HttpException(403);
    }


    public function index(Request $request): Response
    {
        $participants = Participant::getAll();

        return $this->html([
            'participants' => $participants
        ]);
    }



    public function add(Request $request): Response
    {
        $yearId = $request->get('event_year_id');
        $returnYearId = (int)$request->get('return_year_id');

        return $this->html([
            'yearId' => $yearId,
            'returnYearId' => $returnYearId
        ], 'form');
    }



    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new \Framework\Http\HttpException(405);
        }

        // Načítame údaje z formulára
        $firstName = trim((string)$request->post('first_name'));
        $lastName = trim((string)$request->post('last_name'));
        $email = trim((string)$request->post('email'));
        $category = (string)$request->post('category');
        $birthDate = (string)$request->post('birth_date');
        $time = trim((string)$request->post('time'));


        $year = (int)$request->post('event_year_id');


        // Základná kontrola povinných údajov
        // 1. Meno a priezvisko
        if (
            mb_strlen($firstName) < 2 ||
            mb_strlen($firstName) > 100 ||
            mb_strlen($lastName) < 2 ||
            mb_strlen($lastName) > 100
        ) {
            throw new HttpException(400);
        }

        // 2. Email
        if (
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            throw new HttpException(400);
        }

        // 3. Datum narodenia
        $date = \DateTimeImmutable::createFromFormat(
            '!Y-m-d',
            $birthDate
        );

        $dateErrors = \DateTimeImmutable::getLastErrors();

        if (
            $date === false ||
            $date->format('Y-m-d') !== $birthDate ||
            (
                $dateErrors !== false &&
                (
                    $dateErrors['warning_count'] > 0 ||
                    $dateErrors['error_count'] > 0
                )
            ) ||
            $date > new \DateTimeImmutable('today')
        ) {
            throw new HttpException(400);
        }

        // 4. Kategoria
        if (!in_array($category, ['muž', 'žena'], true)) {
            throw new HttpException(400);
        }

        // 5. Overenie existujuceho rocnika
        if (
            $year <= 0 ||
            EventYear::getOne($year) === null
        ) {
            throw new HttpException(400);
        }

        // 6. Kontrola dosiahnuteho casu
        if (
            $time !== '' &&
            !preg_match(
                '/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/',
                $time
            )
        ) {
            throw new HttpException(400);
        }

        // Zistíme, či ide o úpravu alebo pridanie
        $id = (int)$request->post('id');

        if ($id > 0) {
            // Úprava existujúceho účastníka
            $participant = Participant::getOne($id);

            if ($participant === null) {
                throw new \Framework\Http\HttpException(404);
            }
        } else {
            // Pridanie nového účastníka
            $participant = new Participant();
        }

        $participant->setFirstName($firstName);
        $participant->setLastName($lastName);
        $participant->setEmail($email);
        $participant->setBirthDate($birthDate);
        $participant->setCategory($category);
        $participant->setEventYearId($year);
        $participant->setTime($time === '' ? null : $time);

        $participant->save();

        // Návrat na detail ročníka
        $returnYearId = (int)$request->post('return_year_id');

        if ($returnYearId > 0 &&
            \App\Models\EventYear::getOne($returnYearId) !== null) {

            return $this->redirect(
                $this->url('eventYear.detail', [
                    'id' => $returnYearId
                ])
            );
        }

        // Bežné pridanie alebo úprava účastníka
        return $this->redirect($this->url('participant.index'));
    }


    public function edit(Request $request): Response
    {
        // Získame ID účastníka z URL adresy
        $id = (int)$request->get('id');

        // Načítame účastníka z databázy pomocou ORM
        $participant = Participant::getOne($id);

        // Ak účastník neexistuje, zobrazíme chybu 404
        if ($participant === null) {
            throw new \Framework\Http\HttpException(404);
        }

        $returnYearId = (int)$request->get('return_year_id');

        return $this->html([
            'participant' => $participant,
            'returnYearId' => $returnYearId
        ], 'form');
    }


    public function delete(Request $request): Response
    {
        // Mazanie povoľujeme iba cez POST
        if (!$request->isPost()) {
            throw new \Framework\Http\HttpException(405);
        }

        // Získame ID účastníka z formulára
        $id = (int)$request->post('id');

        if ($id <= 0) {
            throw new \Framework\Http\HttpException(400);
        }

        // Načítame účastníka pomocou ORM
        $participant = Participant::getOne($id);

        // Skontrolujeme, či existuje
        if ($participant === null) {
            throw new \Framework\Http\HttpException(404);
        }


        $participant->delete();

        $returnYearId = (int)$request->post('return_year_id');

        if ($returnYearId > 0 &&
            \App\Models\EventYear::getOne($returnYearId) !== null) {

            return $this->redirect(
                $this->url('eventYear.detail', [
                    'id' => $returnYearId
                ])
            );
        }

        return $this->redirect($this->url('participant.index'));

    }



}

