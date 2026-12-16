<?php

namespace App\Models;

use Framework\Core\Model;

class Checkpoint extends Model
{
    protected static ?string $tableName = 'checkpoints';

    protected ?int $id = null;
    protected ?string $name = null;
    protected ?string $description = null;

    protected ?float $position_x = null;
    protected ?float $position_y = null;

    protected int $sort_order = 0;
    protected string $type = 'stanoviste';

    protected ?string $image_url = null;
    protected ?string $google_maps_url = null;


    // ID stanovista
    public function getId(): ?int
    {
        return $this->id;
    }

    // Nazov stanovista
    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    // Popis stanovista
    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    // Horizontalna pozicia v percentach
    public function getPositionX(): ?float
    {
        return $this->position_x;
    }

    public function setPositionX(float $positionX): void
    {
        $this->position_x = $positionX;
    }

    // Vertikalna pozicia v percentach
    public function getPositionY(): ?float
    {
        return $this->position_y;
    }

    public function setPositionY(float $positionY): void
    {
        $this->position_y = $positionY;
    }

    // Poradie stanovista
    public function getSortOrder(): int
    {
        return $this->sort_order;
    }

    public function setSortOrder(int $sortOrder): void
    {
        $this->sort_order = $sortOrder;
    }

    // Typ stanovista
    public function getType(): string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }


// URL obrazka stanovista
    public function getImageUrl(): ?string
    {
        return $this->image_url;
    }

    public function setImageUrl(?string $imageUrl): void
    {
        $this->image_url = $imageUrl;
    }

// URL polohy v Google Maps
    public function getGoogleMapsUrl(): ?string
    {
        return $this->google_maps_url;
    }

    public function setGoogleMapsUrl(?string $googleMapsUrl): void
    {
        $this->google_maps_url = $googleMapsUrl;
    }

}

