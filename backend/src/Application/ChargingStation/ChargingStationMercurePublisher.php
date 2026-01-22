<?php

namespace App\Application\ChargingStation;

use App\Domain\ChargingStation\Enum\ChargingStationEvent;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Serializer\SerializerInterface;

final class ChargingStationMercurePublisher
{

    public const TOPIC = 'https://charge-hero.com/status';
    public function __construct(
        private HubInterface $hub,
        private SerializerInterface $serializer
    ) {

    }

    public function publish(ChargingStationEvent $event, mixed $payload): void
    {
        $this->hub->publish(new Update(
            self::TOPIC,
            $this->serializer->serialize([
                'type' => $event->value,
                'payload' => $payload
            ], 'json')
        ));
    }

}
