<?php

namespace App\Controllers;

use App\Models\Checkpoint;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\HttpException;

class CheckpointController extends BaseController
{
    // Stanovistia moze spravovat iba administrator
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        $identity = $this->user->getIdentity();

        return $identity instanceof User
            && $identity->getRole() === 'admin';
    }

// Predvolena akcia kontrolera
    public function index(Request $request): Response
    {
        return $this->redirect($this->url('home.map'));
    }

    // Formular na pridanie stanovista
    public function add(Request $request): Response
    {
        return $this->html();
    }

    // Ulozenie noveho stanovista
    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $idInput = $request->post('id');

        $id = ($idInput === null || $idInput === '')
            ? 0
            : filter_var($idInput, FILTER_VALIDATE_INT);

        if ($id === false || $id < 0) {
            throw new HttpException(400);
        }

        $name = trim((string)$request->post('name'));
        $description = trim((string)$request->post('description'));


        // Nacitame URL obrazka a Google Maps
        $imageUrl = trim((string)$request->post('image_url'));
        $googleMapsUrl = trim((string)$request->post('google_maps_url'));

        $xInput = $request->post('position_x');
        $yInput = $request->post('position_y');

        $sortInput = $request->post('sort_order');
        $type = (string)$request->post('type');


// Prisna kontrola poradia
        $sortOrder = filter_var(
            $sortInput,
            FILTER_VALIDATE_INT
        );

// Kontrola udajov stanovista
        if (
            mb_strlen($name) < 2 ||
            mb_strlen($name) > 100 ||
            mb_strlen($description) > 1000 ||
            !is_numeric($xInput) ||
            !is_numeric($yInput) ||
            $sortOrder === false ||
            $sortOrder < 0 ||
            $sortOrder > 99 ||
            !in_array($type, ['start', 'stanoviste', 'ciel'], true)
        ) {
            throw new HttpException(400);
        }


        $x = (float)$xInput;
        $y = (float)$yInput;

        if (
            !is_finite($x) ||
            !is_finite($y) ||
            $x < 0 || $x > 100 ||
            $y < 0 || $y > 100
        ) {
            throw new HttpException(400);
        }


// Kontrola dlzky URL adries
        if (
            strlen($imageUrl) > 2048 ||
            strlen($googleMapsUrl) > 2048
        ) {
            throw new HttpException(400);
        }

// Povolit iba HTTP a HTTPS adresy
        foreach ([$imageUrl, $googleMapsUrl] as $url) {
            if ($url === '') {
                continue;
            }

            $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));

            if (
                filter_var($url, FILTER_VALIDATE_URL) === false ||
                !in_array($scheme, ['http', 'https'], true)
            ) {
                throw new HttpException(400);
            }
        }

// Google Maps odkaz musi smerovat na povolenu domenu
        if ($googleMapsUrl !== '') {
            $host = strtolower(
                (string)parse_url($googleMapsUrl, PHP_URL_HOST)
            );

            $allowedHosts = [
                'google.com',
                'www.google.com',
                'maps.google.com',
                'maps.app.goo.gl'
            ];

            if (!in_array($host, $allowedHosts, true)) {
                throw new HttpException(400);
            }
        }

// Rozlisenie vytvorenia a upravy stanovista
        if ($id > 0) {
            // Uprava existujuceho stanovista
            $checkpoint = Checkpoint::getOne($id);

            if ($checkpoint === null) {
                throw new HttpException(404);
            }
        } else {
            // Vytvorenie noveho stanovista
            $checkpoint = new Checkpoint();
        }

        $checkpoint->setName($name);
        $checkpoint->setDescription($description);
        $checkpoint->setPositionX($x);
        $checkpoint->setPositionY($y);
        $checkpoint->setSortOrder($sortOrder);
        $checkpoint->setType($type);

        $checkpoint->setImageUrl(
            $imageUrl !== '' ? $imageUrl : null
        );

        $checkpoint->setGoogleMapsUrl(
            $googleMapsUrl !== '' ? $googleMapsUrl : null
        );

        // Ulozenie do databazy
        $checkpoint->save();

        // Navrat na verejnu mapu
        return $this->redirect($this->url('home.map'));
    }


    public function edit(Request $request): Response
    {
        // Ziskame ID stanovista z URL
        $id = (int)$request->get('id');

        if ($id <= 0) {
            throw new HttpException(400);
        }

        // Nacitame stanoviste z databazy
        $checkpoint = Checkpoint::getOne($id);

        if ($checkpoint === null) {
            throw new HttpException(404);
        }

        // Odovzdame udaje do formulara na upravu
        return $this->html([
            'checkpoint' => $checkpoint
        ]);
    }

    public function delete(Request $request): Response
    {
        // Mazanie povolime iba cez POST
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        $id = (int)$request->post('id');

        if ($id <= 0) {
            throw new HttpException(400);
        }

        // Nacitame stanoviste
        $checkpoint = Checkpoint::getOne($id);

        if ($checkpoint === null) {
            throw new HttpException(404);
        }

        // Vymazanie z databazy
        $checkpoint->delete();

        return $this->redirect($this->url('home.map'));
    }


}

