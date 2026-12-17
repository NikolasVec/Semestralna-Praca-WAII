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


    public function registration(Request $request): Response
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

    public function register(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new \Framework\Http\HttpException(405);
        }

        // Nacitanie udajov z registracneho formulara
        $firstName = trim((string)$request->post('first_name'));
        $lastName = trim((string)$request->post('last_name'));
        $email = trim((string)$request->post('email'));
        $birthDate = (string)$request->post('birth_date');
        $category = (string)$request->post('category');

        // Zakladna kontrola udajov
        if ($firstName === '' || $lastName === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            !\DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate)) {
            throw new \Framework\Http\HttpException(400);
        }

        if (!in_array($category, ['muž', 'žena'], true)) {
            throw new \Framework\Http\HttpException(400);
        }


// Nacitame rocniky od najnovsieho
        $years = EventYear::getAll(orderBy: 'year DESC');

        $yearId = null;

// Najdeme najnovsi otvoreny rocnik
        foreach ($years as $year) {
            if ($year->getIsClosed() === 0) {
                $yearId = $year->getId();
                break;
            }
        }

// Ak neexistuje otvoreny rocnik, registraciu zamietneme
        if ($yearId === null) {
            throw new \Framework\Http\HttpException(400);
        }


        // Vytvorime noveho ucastnika
        $participant = new Participant();

        $participant->setFirstName($firstName);
        $participant->setLastName($lastName);
        $participant->setEmail($email);
        $participant->setBirthDate($birthDate);
        $participant->setCategory($category);
        $participant->setEventYearId($yearId);
        $participant->setTime(null);

        // Ulozenie cez ORM
        $participant->save();

        // Presmerovanie na potvrdenie registracie
        return $this->redirect($this->url('home.success'));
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
