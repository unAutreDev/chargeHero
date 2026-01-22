<?php

namespace App\Domain\ChargingStation\Model;

class LocationModel
{
    public function __construct(
        private string $x,
        private string $y
    ) {
    }

    public function getX(): string
    {
        return $this->x;
    }

    public function getY(): string
    {
        return $this->y;
    }
}
