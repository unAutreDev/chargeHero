<?php

namespace App\Repository;

use App\Domain\ChargingStation\Model\ChargingStationModel;
use App\Domain\ChargingStation\ChargingStationRepositoryInterface;

class InMemoryChargingStationRepository implements ChargingStationRepositoryInterface
{
    private array $stations = [];

    public function findAll(): array
    {
        return array_values($this->stations);
    }

    public function findById(string $id): ?ChargingStationModel
    {
        return $this->stations[$id] ?? null;
    }

    public function save(ChargingStationModel $station): string
    {
        $id = $station->getLocation()->getX() . '-' . $station->getLocation()->getY();
        $this->stations[$id] = $station;
        return $id;
    }

    public function delete(string $id): void
    {
        unset($this->stations[$id]);
    }
}
