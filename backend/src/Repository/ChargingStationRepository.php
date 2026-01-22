<?php

namespace App\Repository;

use App\Domain\ChargingStation\ChargingStationRepositoryInterface;
use App\Domain\ChargingStation\Model\ChargingStationModel;
use App\Domain\ChargingStation\Model\LocationModel;
use App\Entity\ChargingStation;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ChargingStation>
 */
class ChargingStationRepository extends ServiceEntityRepository implements ChargingStationRepositoryInterface
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, ChargingStation::class);
    }

    public function findAll(): array{
        return $this->findBy([]);
    }

    public function findById(string $id): ?ChargingStationModel{
         $stationEntity = $this->findOneByLocation($id);
         if ($stationEntity) {
            list($x,$y) =explode('-', $stationEntity->getLocation());
             return new ChargingStationModel(
                 $id,
                 $stationEntity->getName(),
                 $stationEntity->getStatus(),
                 new LocationModel(
                     $x,
                     $y
                 )
             );
         }
         return null;
    }

    public function save(ChargingStationModel $station): string {
       $id = $station->getLocation()->getX() . '-' . $station->getLocation()->getY();
        $stationEntity = $this->findOneByLocation($station->getId());
        if (!$stationEntity) {
            $stationEntity = new ChargingStation();
        }
        $stationEntity->setName($station->getName());
        $stationEntity->setStatus($station->getStatus());
        $stationEntity->setLocation($id);


        $this->getEntityManager()->persist($stationEntity);
        $this->getEntityManager()->flush();

        return $id;
    }

      public function saveEntity(ChargingStation $station): void {

        $this->getEntityManager()->persist($station);
        $this->getEntityManager()->flush();

    }

    public function delete(string $id): void{
        $station = $this->findOneByLocation($id);
        if ($station) {
            $this->getEntityManager()->remove($station);
            $this->getEntityManager()->flush();
        }
    }
}
