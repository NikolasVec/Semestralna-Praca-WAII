<?php

namespace App\Controllers;

use App\Models\EventYear;
use App\Models\Participant;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\User;
use Framework\Http\HttpException;

class EventYearController extends BaseController
{

    public function authorize(Request $request, string $action): bool
    {
        // Kontrola prihlasenia
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        // Ziskame prihlaseneho pouzivatela
        $identity = $this->user->getIdentity();

        if (!$identity instanceof User) {
            throw new HttpException(403);
        }

        // Zistime rolu
        $role = $identity->getRole();

        // Administrator ma pristup ku vsetkym akciam
        if ($role === 'admin') {
            return true;
        }

        // Organizator moze zobrazit zoznam a detail rocnika
        if (
            $role === 'organizer' &&
            in_array($action, ['index', 'detail'], true)
        ) {
            return true;
        }

        // Ostatne operacie su zakazane
        throw new HttpException(403);
    }

    public function index(Request $request): Response
    {
        // Načítame všetky ročníky z databázy
        $years = EventYear::getAll(orderBy: 'year DESC');

        // Pošleme ich do pohľadu
        return $this->html([
            'years' => $years
        ]);
    }

    public function add(Request $request): Response
    {
        return $this->html([], 'form');
    }



    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new \Framework\Http\HttpException(405);
        }

// Nacitanie hodnot z formulara
        $yearInput = $request->post('year');
        $idInput = $request->post('id');
        $isClosedInput = $request->post('is_closed');

// Prisna kontrola roka
        $year = filter_var(
            $yearInput,
            FILTER_VALIDATE_INT
        );

// ID je nepovinne pri vytvarani rocnika
        $id = ($idInput === null || $idInput === '')
            ? 0
            : filter_var($idInput, FILTER_VALIDATE_INT);

// Kontrola stavu rocnika
        $isClosed = filter_var(
            $isClosedInput,
            FILTER_VALIDATE_INT
        );

        if (
            $year === false ||
            $year === null ||
            $year < 2000 ||
            $year > 2100 ||
            $id === false ||
            $id < 0 ||
            $isClosed === false ||
            !in_array($isClosed, [0, 1], true)
        ) {
            throw new HttpException(400);
        }

        if ($id > 0) {
            // UPDATE - načítame existujúci ročník
            $eventYear = EventYear::getOne($id);

            if ($eventYear === null) {
                throw new \Framework\Http\HttpException(404);
            }
        } else {
            // CREATE - vytvoríme nový ročník
            $eventYear = new EventYear();
        }

        // ID musí byť rovnaké ako rok konania
        $eventYear->setId($year);
        $eventYear->setYear($year);
        $eventYear->setIsClosed($isClosed);

        // Uloženie pomocou ORM
        $eventYear->save();

        return $this->redirect($this->url('eventYear.index'));
    }



    public function edit(Request $request): Response
    {
        // Získame ID ročníka z URL
        $id = (int)$request->get('id');

        // Načítame ročník pomocou ORM
        $eventYear = EventYear::getOne($id);

        if ($eventYear === null) {
            throw new \Framework\Http\HttpException(404);
        }

        // Zobrazíme formulár
        return $this->html([
            'eventYear' => $eventYear
        ], 'form');
    }


    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new \Framework\Http\HttpException(405);
        }

        // Získame ID ročníka
        $id = (int)$request->post('id');

        // Načítame ročník cez ORM
        $eventYear = EventYear::getOne($id);

        if ($eventYear === null) {
            throw new \Framework\Http\HttpException(404);
        }

        // Ročník s účastníkmi nemožno vymazať
        if ($eventYear->getPocetUcastnikov() > 0) {
            throw new \Framework\Http\HttpException(400);
        }

        // Vymazanie pomocou ORM
        $eventYear->delete();

        return $this->redirect($this->url('eventYear.index'));
    }


    public function detail(Request $request): Response
    {
        // Získame ID ročníka z URL
        $id = (int)$request->get('id');

        // Načítame ročník pomocou ORM
        $eventYear = EventYear::getOne($id);

        if ($eventYear === null) {
            throw new \Framework\Http\HttpException(404);
        }

        // Načítame všetkých účastníkov daného ročníka
        $participants = $eventYear->getAllRelated(
            Participant::class,
            'event_year_id'
        );

        return $this->html([
            'eventYear' => $eventYear,
            'participants' => $participants
        ]);
    }



}

