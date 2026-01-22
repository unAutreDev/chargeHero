<?php

namespace App\Controller;

use App\Domain\ChargingStation\ChargingStationRepositoryInterface;
use App\Domain\ChargingStation\Enum\ChargingStationEvent;
use App\Domain\ChargingStation\Model\ChargingStationModel;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapRequestPayload;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

final class StationChargingController extends AbstractController
{

    public function __construct(
        private readonly ChargingStationRepositoryInterface $repository,
        private readonly HubInterface $hub,
        private readonly SerializerInterface $serializer
    ) {
    }


    #[Route('/api/stationcharging', name: 'app_station_charging', methods: ['POST'])]
    public function addStation(
        #[MapRequestPayload] ChargingStationModel $station
    ): JsonResponse {

        $id = $this->repository->save($station);

        $stationUpdated = new ChargingStationModel(
            $id,
            $station->getName(),
            $station->getStatus(),
            $station->getLocation()
        );

        $this->hub->publish(new Update(
            'https://charge-hero.com/status',
            $this->serializer->serialize([
                'type' => ChargingStationEvent::STATION_CREATED->value,
                'payload' => $stationUpdated
            ], 'json')
        ));

        return new JsonResponse(['status' => 'Station added!']);
    }

    #[Route('/api/stationcharging/{id}', name: 'app_station_delete', methods: ['DELETE'])]
    public function deleteStation(
        string $id
    ): JsonResponse {
        $this->repository->delete($id);

        $this->hub->publish(new Update(
            'https://charge-hero.com/status',
            json_encode([
                'type' => ChargingStationEvent::STATION_DELETED->value,
                'payload' => ['id' => $id]
            ])
        ));

        return new JsonResponse(['status' => 'Station deleted!']);
    }

    #[Route('/api/stationcharging/{id}/repair', name: 'app_station_repair', methods: ['PATCH'])]
    public function repairStation(
        string $id
    ): JsonResponse {
        $station = $this->repository->findById($id);
        if (!$station) {
            return new JsonResponse(['error' => 'Station not found'], Response::HTTP_NOT_FOUND);
        }

        // Simulating repair by updating status
        $updatedStation = new ChargingStationModel(
            $id,
            $station->getName(),
            'available',
            $station->getLocation()
        );
        $this->repository->save($updatedStation);

        $this->hub->publish(new Update(
            'https://charge-hero.com/status',
            $this->serializer->serialize([
                'type' => ChargingStationEvent::STATION_UPDATED->value,
                'payload' => $updatedStation
            ], 'json')
        ));

        return new JsonResponse(['status' => 'Station repaired!']);
    }
}
