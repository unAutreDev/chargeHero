<?php

namespace App\Controller;

use App\Domain\ChargingStation\ChargingStationRepositoryInterface;
use App\Domain\ChargingStation\Enum\ChargingStationEvent;
use App\Domain\ChargingStation\Enum\ChargingStationStatus;
use App\Domain\ChargingStation\Model\ChargingStationModel;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Serializer\SerializerInterface;

class MercureTestController extends AbstractController
{
 public function __construct(
        private readonly ChargingStationRepositoryInterface $repository,
        private readonly HubInterface $hub,
        private readonly SerializerInterface $serializer
    ) {
    }


    #[Route('/api/test-mercure', name: 'app_test_mercure')]
    public function index(): JsonResponse
    {
        $update = new Update(
            'https://charge-hero.com/status',
            json_encode(['type' => ChargingStationEvent::STATION_CREATED->value, 'payload' => ['id' => '1', 'name' => 'Station 1', 'status' => 'available', 'location' => ['x' => 1, 'y' => 1]]])
        );


        $this->hub->publish($update);

        return new JsonResponse(['status' => 'Update published!']);
    }

}
