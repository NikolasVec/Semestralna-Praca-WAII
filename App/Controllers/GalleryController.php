<?php

namespace App\Controllers;

use App\Models\EventYear;
use App\Models\GalleryPhoto;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use Framework\Http\HttpException;

class GalleryController extends BaseController
{
    // Spravu fotografii povolime iba adminovi
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }

        $identity = $this->user->getIdentity();

        return $identity instanceof User
            && $identity->getRole() === 'admin';
    }

    public function index(Request $request): Response
    {
        return $this->redirect($this->url('home.gallery'));
    }

    // Formular na pridavanie fotografii
    public function add(Request $request): Response
    {
        $years = EventYear::getAll(
            orderBy: 'year DESC'
        );

        return $this->html([
            'years' => $years
        ]);
    }

    // Nahravanie fotografii
    public function upload(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        // Vybrany rocnik
        $yearId = filter_var(
            $request->post('event_year_id'),
            FILTER_VALIDATE_INT
        );

        if ($yearId === false || $yearId <= 0) {
            throw new HttpException(400);
        }

        $eventYear = EventYear::getOne($yearId);

        if ($eventYear === null) {
            throw new HttpException(404);
        }

        // Kontrola nahranych suborov
        if (
            !isset($_FILES['photos']) ||
            !is_array($_FILES['photos']['name'])
        ) {
            throw new HttpException(400);
        }

        $files = $_FILES['photos'];
        $count = count($files['name']);

        // Maximalne 20 fotografii naraz
        if ($count < 1 || $count > 20) {
            throw new HttpException(400);
        }

        // Maximalne 10 MB na fotografiu
        $maxSize = 10 * 1024 * 1024;

        // Povolené obrazkove formaty
        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ];

        // Adresar pre fotografie
        $relativeDirectory =
            'uploads/gallery/' . (int)$eventYear->getYear();

        $publicDirectory = dirname(__DIR__, 2) . '/public';

        $targetDirectory =
            $publicDirectory . '/' . $relativeDirectory;

        // Najskor skontrolujeme vsetky subory
        $validatedFiles = [];

        $finfo = new \finfo(FILEINFO_MIME_TYPE);

        for ($i = 0; $i < $count; $i++) {

            $error = $files['error'][$i];
            $size = $files['size'][$i];
            $tmpName = $files['tmp_name'][$i];

            if ($error !== UPLOAD_ERR_OK) {
                throw new HttpException(400);
            }

            if (
                !is_numeric($size) ||
                $size <= 0 ||
                $size > $maxSize ||
                !is_string($tmpName) ||
                !is_uploaded_file($tmpName)
            ) {
                throw new HttpException(400);
            }

            // Overenie skutocneho MIME typu
            $mimeType = $finfo->file($tmpName);

            if (!isset($allowedTypes[$mimeType])) {
                throw new HttpException(400);
            }

            // Overenie, ze ide o obrazok
            if (getimagesize($tmpName) === false) {
                throw new HttpException(400);
            }

            $validatedFiles[] = [
                'tmp_name' => $tmpName,
                'extension' => $allowedTypes[$mimeType]
            ];
        }

        // Vytvorime adresar, ak neexistuje
        if (
            !is_dir($targetDirectory) &&
            !mkdir($targetDirectory, 0755, true) &&
            !is_dir($targetDirectory)
        ) {
            throw new HttpException(500);
        }

        $savedPaths = [];

        try {
            // Ulozenie fotografii
            foreach ($validatedFiles as $file) {

                // Nahodny bezpecny nazov
                $fileName = bin2hex(random_bytes(16))
                    . '.' . $file['extension'];

                $relativePath =
                    $relativeDirectory . '/' . $fileName;

                $fullPath =
                    $targetDirectory . '/' . $fileName;

                if (!move_uploaded_file(
                    $file['tmp_name'],
                    $fullPath
                )) {
                    throw new \RuntimeException(
                        'Nepodarilo sa ulozit fotografiu.'
                    );
                }

                $savedPaths[] = $fullPath;

                // Zapis do databazy
                $photo = new GalleryPhoto();
                $photo->setEventYearId($yearId);
                $photo->setFilePath($relativePath);
                $photo->save();
            }

        } catch (\Throwable $e) {

            // Pri chybe odstranime novo ulozene subory
            foreach ($savedPaths as $path) {
                if (is_file($path)) {
                    unlink($path);
                }
            }

            throw $e;
        }

        $albumUrl = $this->url('home.album', [
            'year' => $eventYear->getYear()
        ]);

        // Ak ide o AJAX poziadavku, vratime JSON
        if (
            ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') ===
            'XMLHttpRequest'
        ) {
            return $this->json([
                'success' => true,
                'message' => 'Fotografie boli uspesne nahrate.',
                'count' => count($validatedFiles),
                'redirect' => $albumUrl
            ]);
        }

// Bezny formular bude fungovat aj bez JavaScriptu
        return $this->redirect($albumUrl);

    }


    public function delete(Request $request): Response
    {
        // Mazanie povolime iba cez POST
        if (!$request->isPost()) {
            throw new HttpException(405);
        }

        // ID fotografie
        $id = filter_var(
            $request->post('id'),
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id === null || $id <= 0) {
            throw new HttpException(400);
        }

        // Nacitame fotografiu
        $photo = GalleryPhoto::getOne($id);

        if ($photo === null) {
            throw new HttpException(404);
        }

        // Zistime rocnik fotografie
        $eventYear = EventYear::getOne(
            $photo->getEventYearId()
        );

        if ($eventYear === null) {
            throw new HttpException(404);
        }

        // Bezpecne overime cestu k suboru
        $year = (int)$eventYear->getYear();

        $relativeDirectory = 'uploads/gallery/' . $year;
        $relativePath = $photo->getFilePath();

        $expectedPattern =
            '~^uploads/gallery/' . $year .
            '/[a-f0-9]{32}\.(jpg|png|webp)$~';

        if (!preg_match($expectedPattern, $relativePath)) {
            throw new HttpException(400);
        }

        $publicDirectory = dirname(__DIR__, 2) . '/public';

        $targetDirectory = realpath(
            $publicDirectory . '/' . $relativeDirectory
        );

        $fullPath = realpath(
            $publicDirectory . '/' . $relativePath
        );

        // Nedovolime mazanie suborov mimo galerie
        if (
            $targetDirectory === false ||
            $fullPath === false ||
            dirname($fullPath) !== $targetDirectory ||
            !is_file($fullPath)
        ) {
            throw new HttpException(500);
        }

        // Vymazeme fyzicky subor
        if (!unlink($fullPath)) {
            throw new HttpException(500);
        }

        // Odstranime zaznam z databazy
        $photo->delete();

        // Vratime sa do povodneho albumu
        return $this->redirect(
            $this->url('home.album', [
                'year' => $year
            ])
        );
    }

}
