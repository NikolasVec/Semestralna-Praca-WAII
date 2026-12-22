<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\EventYear;
use App\Models\Participant;
use App\Models\Checkpoint;
use App\Models\GalleryPhoto;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * This controller includes actions that are accessible to all users, including a default landing page and a contact
 * page. It provides a mechanism for authorizing actions based on user permissions.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * In this implementation, all actions are authorized unconditionally.
     *
     * @param string $action The action name to authorize.
     * @return bool Returns true, allowing all actions.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     */
    public function index(Request $request): Response
    {
        return $this->html();
    }


    /**
     * Displays the contact page.
     *
     * This action serves the HTML view for the contact page, which is accessible to all users without any
     * authorization.
     *
     * @return Response The response object containing the rendered HTML for the contact page.
     */
    public function contact(Request $request): Response
    {
        return $this->html();
    }

    public function success(Request $request): Response
    {
        return $this->html();
    }


    public function registration(Request $request): Response
    {
        return $this->html([
            'errorMessage' => null,
            'old' => []
        ]);
    }


    public function register(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new \Framework\Http\HttpException(405);
        }

        // Nacitanie udajov z formulara
        $firstName = trim((string)$request->post('first_name'));
        $lastName = trim((string)$request->post('last_name'));
        $email = trim((string)$request->post('email'));
        $birthDate = (string)$request->post('birth_date');
        $category = (string)$request->post('category');

        // Zachovanie zadanych udajov pri chybe
        $old = [
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'birth_date' => $birthDate,
            'category' => $category
        ];

        // Pomocna funkcia na zobrazenie chyby
        $showError = function (string $message) use ($old): Response {
            return $this->html([
                'errorMessage' => $message,
                'old' => $old
            ], 'registration');
        };

        // 1. Kontrola mena
        if (
            mb_strlen($firstName) < 2 ||
            mb_strlen($firstName) > 100
        ) {
            return $showError(
                'Meno musí obsahovať 2 až 100 znakov.'
            );
        }

        // 2. Kontrola priezviska
        if (
            mb_strlen($lastName) < 2 ||
            mb_strlen($lastName) > 100
        ) {
            return $showError(
                'Priezvisko musí obsahovať 2 až 100 znakov.'
            );
        }

        // 3. Kontrola e-mailu
        if (
            strlen($email) > 150 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return $showError(
                'Zadaná e-mailová adresa nie je platná.'
            );
        }

        // 4. Kontrola datumu narodenia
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
            )
        ) {
            return $showError(
                'Zadaj platný dátum narodenia.'
            );
        }

        // Datum nesmie byt v buducnosti
        $today = new \DateTimeImmutable('today');

        if ($date > $today) {
            return $showError(
                'Dátum narodenia nemôže byť v budúcnosti.'
            );
        }

        // 5. Kontrola kategorie
        if (!in_array($category, ['muž', 'žena'], true)) {
            return $showError(
                'Vyber platnú kategóriu.'
            );
        }

        // 6. Nacitanie rocnikov
        $years = EventYear::getAll(
            orderBy: 'year DESC'
        );

        $yearId = null;

        // Najdeme najnovsi otvoreny rocnik
        foreach ($years as $year) {
            if ($year->getIsClosed() === 0) {
                $yearId = $year->getId();
                break;
            }
        }

        // Ak neexistuje otvoreny rocnik
        if ($yearId === null) {
            return $showError(
                'Registrácia momentálne nie je otvorená.'
            );
        }

        // 7. Vytvorenie ucastnika
        $participant = new Participant();

        $participant->setFirstName($firstName);
        $participant->setLastName($lastName);
        $participant->setEmail($email);
        $participant->setBirthDate($birthDate);
        $participant->setCategory($category);
        $participant->setEventYearId($yearId);
        $participant->setTime(null);

        // Ulozenie do databazy
        $participant->save();

        // Uspesna registracia
        return $this->redirect(
            $this->url('home.success')
        );
    }


    public function results(Request $request): Response
    {
        // Nacitame rocniky od najnovsieho
        $years = EventYear::getAll(orderBy: 'year DESC');

        $resultsByYear = [];

        foreach ($years as $year) {

            // Zobrazime iba uzatvorene rocniky
            if ($year->getIsClosed() !== 1) {
                continue;
            }

            // Ucastnici konkretneho rocnika
            $participants = $year->getAllRelated(
                Participant::class,
                'event_year_id'
            );

            $resultsByYear[] = [
                'year' => $year,
                'participants' => $participants
            ];
        }

        return $this->html([
            'resultsByYear' => $resultsByYear
        ]);
    }

    public function searchResults(Request $request): Response
    {
        // Vstupy z URL
        $year = filter_var(
            $request->get('year'),
            FILTER_VALIDATE_INT
        );

        $search = trim((string)$request->get('search'));
        $category = (string)($request->get('category') ?? 'all');

        // Kontrola vstupov
        if (
            $year === false ||
            $year === null ||
            $year < 1 ||
            mb_strlen($search) > 100 ||
            !in_array($category, ['all', 'muž', 'žena'], true)
        ) {
            throw new \Framework\Http\HttpException(400);
        }

        // Najdeme pozadovany rocnik
        $eventYear = EventYear::getAll(
            '`year` = ?',
            [$year]
        )[0] ?? null;

        // Vysledky zobrazujeme iba pre uzatvorene rocniky
        if (
            $eventYear === null ||
            $eventYear->getIsClosed() !== 1
        ) {
            throw new \Framework\Http\HttpException(404);
        }

        // Nacitame ucastnikov z databazy
        $participants = Participant::getAll(
            '`event_year_id` = ?',
            [$eventYear->getId()]
        );


// Najskor zoradime VSETKYCH ucastnikov podla casu
        usort($participants, function ($a, $b) {
            $timeA = $a->getTime();
            $timeB = $b->getTime();

            if (empty($timeA) && empty($timeB)) {
                return 0;
            }

            if (empty($timeA)) {
                return 1;
            }

            if (empty($timeB)) {
                return -1;
            }

            return strcmp($timeA, $timeB);
        });

        $results = [];
        $position = 0;

// Poradie pridelime este PRED filtrovanim
        foreach ($participants as $participant) {

            $time = $participant->getTime();

            if (!empty($time)) {
                $position++;
            }

            $fullName = $participant->getFirstName()
                . ' ' . $participant->getLastName();

            // Filtrovanie mena
            if (
                $search !== '' &&
                mb_stripos($fullName, $search, 0, 'UTF-8') === false
            ) {
                continue;
            }

            // Filtrovanie kategorie
            if (
                $category !== 'all' &&
                $participant->getCategory() !== $category
            ) {
                continue;
            }

            $results[] = [
                'position' => !empty($time) ? $position : null,
                'name' => $fullName,
                'category' => $participant->getCategory(),
                'time' => $time
            ];
        }

        return $this->json([
            'year' => $year,
            'results' => $results
        ]);

    }

    public function map(Request $request): Response
    {
        // Nacitame stanovistia z databazy podla poradia
        $checkpoints = Checkpoint::getAll(
            orderBy: 'sort_order ASC'
        );

        // Posleme stanovistia do HTML sablony
        return $this->html([
            'checkpoints' => $checkpoints
        ]);
    }

    public function gallery(Request $request): Response
    {
        // Nacitame vsetky rocniky od najnovsieho
        $years = EventYear::getAll(
            orderBy: 'year DESC'
        );

        return $this->html([
            'years' => $years
        ]);
    }

    public function album(Request $request): Response
    {
        // Ziskame rok z URL
        $year = (int)$request->get('year');

        if ($year <= 0) {
            throw new HttpException(400);
        }

        // Najdeme rocnik v databaze
        $eventYear = EventYear::getAll(
            '`year` = ?',
            [$year]
        )[0] ?? null;

        if ($eventYear === null) {
            throw new HttpException(404);
        }

        // Nacitame fotografie daneho rocnika
        $photos = GalleryPhoto::getAll(
            '`event_year_id` = ?',
            [$eventYear->getId()],
            'id DESC'
        );

        return $this->html([
            'eventYear' => $eventYear,
            'photos' => $photos
        ]);
    }






}
