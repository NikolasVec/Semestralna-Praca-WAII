<?php

namespace App\Models;

use Framework\Core\Model;

class GalleryPhoto extends Model
{
    protected static ?string $tableName = 'gallery_photos';

    protected ?int $id = null;

    protected ?int $event_year_id = null;

    protected ?string $file_path = null;


    // ID fotografie

    public function getId(): ?int
    {
        return $this->id;
    }


    // Rocnik podujatia

    public function getEventYearId(): ?int
    {
        return $this->event_year_id;
    }

    public function setEventYearId(int $eventYearId): void
    {
        $this->event_year_id = $eventYearId;
    }


    // Cesta k fotografii

    public function getFilePath(): ?string
    {
        return $this->file_path;
    }

    public function setFilePath(string $filePath): void
    {
        $this->file_path = $filePath;
    }
}

