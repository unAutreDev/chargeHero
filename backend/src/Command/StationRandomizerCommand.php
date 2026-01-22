<?php

namespace App\Command;

use App\Domain\ChargingStation\ChargingStationRepositoryInterface;
use App\Domain\ChargingStation\Enum\ChargingStationEvent;
use App\Domain\ChargingStation\Enum\ChargingStationStatus;
use App\Entity\ChargingStation;
use App\Repository\ChargingStationRepository;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Symfony\Component\Serializer\SerializerInterface;

#[AsCommand(
    name: 'app:stationRandomizer',
    description: 'Randomly change the status of some charging stations',
)]
class StationRandomizerCommand extends Command
{
      public function __construct(
        private ChargingStationRepository $repository,
        private HubInterface $hub,
        private SerializerInterface $serializer
    ) {
        parent::__construct();
    }


    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $stations = $this->repository->findAll();

        if (count($stations) === 0) {
            $output->writeln('<comment>No stations found</comment>');
            return Command::SUCCESS;
        }

        $max = min(4, count($stations));
        $stationsToRandomizeCount = rand(1, $max);

        shuffle($stations);
        $stationsToRandomize = array_slice($stations, 0, $stationsToRandomizeCount);

        foreach ($stationsToRandomize as $station) {
            $oldStatus = $station->getStatus();

            $newStatus = rand(0, 1)
                ? ChargingStationStatus::BROKEN->value
                : ChargingStationStatus::CHARGING->value;

            if ($oldStatus === $newStatus) {
                continue;
            }

            $station->setStatus($newStatus);
            $this->repository->saveEntity($station);

            list($x,$y) = explode('-', $station->getLocation());

            $this->hub->publish(new Update(
                'https://charge-hero.com/status',
                $this->serializer->serialize([
                    'type' => ChargingStationEvent::STATION_UPDATED->value,
                    'payload' => [
                        'id' => $station->getLocation(),
                        'status' => $station->getStatus(),
                        'location' => [
                            'x' => $x,
                            'y' => $y,
                        ],
                    ],
                ], 'json')
            ));

            $output->writeln(
                sprintf(
                    '<info>Station %s updated: %s → %s</info>',
                    $station->getId(),
                    $oldStatus,
                    $newStatus
                )
            );
        }

        return Command::SUCCESS;
    }
}
