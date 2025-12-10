<?php

namespace App\EventListener;

use App\Entity\Vehicle;
use App\Entity\VehicleLog;
use App\Enum\ActionEnum;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Events;

#[AsEntityListener(event: Events::postPersist, method: 'postPersist', entity: Vehicle::class)]
#[AsEntityListener(event: Events::postUpdate,method: 'postUpdate', entity:Vehicle::class)]
#[AsEntityListener(event: Events::postRemove, method: 'postRemove', entity: Vehicle::class)]
class ActionLogger
{

    private EntityManagerInterface $em;

    /**
     * @param EntityManagerInterface $em
     */
    public function __construct(EntityManagerInterface $em)
    {
        $this->em = $em;
    }

    function postPersist(Vehicle $vehicle)
    {
        $vehicle_log = new VehicleLog();
        $vehicle_log->setVehicle($vehicle);
        $vehicle_log->setAction(ActionEnum::CREATE);
        $vehicle_log->setCreatedAt(new \DateTimeImmutable());
        $this->em->persist($vehicle_log);
        $this->em->flush();
    }
    function postUpdate(Vehicle $vehicle)
    {
        $vehicle_log = new VehicleLog();
        $vehicle_log->setVehicle($vehicle);
        $vehicle_log->setAction(ActionEnum::UPDATE);
        $vehicle_log->setCreatedAt(new \DateTimeImmutable());
        $this->em->persist($vehicle_log);
        $this->em->flush();
    }
    function postRemove(Vehicle $vehicle)
    {
        $vehicle_log = new VehicleLog();
//       $vehicle_log->setVehicle($vehicle);
        $vehicle_log->setAction(ActionEnum::DELETE);
        $vehicle_log->setCreatedAt(new \DateTimeImmutable());
        $this->em->persist($vehicle_log);
        $this->em->flush();
    }
}
