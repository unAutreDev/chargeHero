<?php

namespace App\Domain\ChargingStation\Enum;

enum ChargingStationEvent: string
{
    case STATION_CREATED = 'STATION_CREATED';
    case STATION_UPDATED = 'STATION_UPDATED';
    case STATION_DELETED = 'STATION_DELETED';
}