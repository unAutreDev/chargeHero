<?php

namespace App\Domain\ChargingStation\Model;

use App\Domain\ChargingStation\Model\LocationModel;

class ChargingStationModel
{
    public function __construct(
        private ?string $id,
        private ?string $name,
        private ?string $status,
        private LocationModel $location
    ) {
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function getStatus(): string
    {
        return $this->status;
    }

    public function getLocation(): LocationModel
    {
        return $this->location;
    }
}
