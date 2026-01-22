<?php

namespace App\Domain\ChargingStation\Enum;

enum ChargingStationStatus: string
{
    case AVAILABLE = 'available';
    case CHARGING = 'charging';
    case BROKEN = 'broken';
}
