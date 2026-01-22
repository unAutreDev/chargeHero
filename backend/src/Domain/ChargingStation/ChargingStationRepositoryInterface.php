<?php

namespace App\Domain\ChargingStation;

use App\Domain\ChargingStation\Model\ChargingStationModel;

interface ChargingStationRepositoryInterface
{
    public function findAll(): array;

    public function findById(string $id): ?ChargingStationModel;

    public function save(ChargingStationModel $station): string;

    public function delete(string $id): void;
}
