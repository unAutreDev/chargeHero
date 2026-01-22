<?php

namespace App\Controller;

use App\Application\ChargingStation\ChargingStationHandler;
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
        private readonly ChargingStationHandler $chargingStationHandler,
    ) {
    }


    #[Route('/api/stationcharging', name: 'app_station_charging', methods: ['POST'])]
    public function addStation(
        #[MapRequestPayload] ChargingStationModel $station
    ): JsonResponse {

        $this->chargingStationHandler->create($station);
        return new JsonResponse(['status' => 'Station added!']);
    }

    #[Route('/api/stationcharging/{id}', name: 'app_station_delete', methods: ['DELETE'])]
    public function deleteStation(
        string $id
    ): JsonResponse {

        $this->chargingStationHandler->delete($id);

        return new JsonResponse(['status' => 'Station deleted!']);
    }

    #[Route('/api/stationcharging/{id}/repair', name: 'app_station_repair', methods: ['PATCH'])]
    public function repairStation(
        string $id
    ): JsonResponse {

        try {
            $this->chargingStationHandler->repair($id);
        } catch (\Exception $e) {
            return new JsonResponse(['error' => 'Failed to repair station'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return new JsonResponse(['status' => 'Station repaired!']);
    }
}
