<?php

namespace App\Application\ChargingStation;

use App\Domain\ChargingStation\ChargingStationRepositoryInterface;
use App\Domain\ChargingStation\Enum\ChargingStationEvent;
use App\Domain\ChargingStation\Enum\ChargingStationStatus;
use App\Domain\ChargingStation\Model\ChargingStationModel;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Serializer\SerializerInterface;

final class ChargingStationHandler
{
    public function __construct(
        private ChargingStationRepositoryInterface $repository,
        private ChargingStationMercurePublisher $mercurePublisher,
    ) {}

    public function create(ChargingStationModel $station): ChargingStationModel
    {
        $id = $this->repository->save($station);

        $stationCreated = new ChargingStationModel(
            $id,
            $station->getName(),
            $station->getStatus(),
            $station->getLocation()
        );

        $this->mercurePublisher->publish(
            ChargingStationEvent::STATION_CREATED,
            $stationCreated
        );

        return $stationCreated;
    }

    public function delete(string $id): void
    {
        $this->repository->delete($id);

        $this->mercurePublisher->publish(
            ChargingStationEvent::STATION_DELETED,
            ['id' => $id]
        );
    }

    public function repair(string $id): ChargingStationModel
    {
        $station = $this->repository->findById($id);
        if (!$station) {
            throw new \Exception('Station not found');
        }

        $updatedStation = new ChargingStationModel(
            $id,
            $station->getName(),
            ChargingStationStatus::AVAILABLE->value,
            $station->getLocation()
        );

        $this->repository->save($updatedStation);

        $this->mercurePublisher->publish(
            ChargingStationEvent::STATION_UPDATED,
            $updatedStation
        );

        return $updatedStation;
    }

}
