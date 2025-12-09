<?php

namespace App\Dto;

use App\Entity\Vehicle;
use App\Entity\VehicleLog;

class VehicleViewDto
{
    public function __construct(
        public int    $id,
        public string $brand,
        public string $model,
        public int    $year,
        /** @var VehicleLog[] $orderItems */
        public array  $logs
    )
    {

    }
    public static function fromEntity(Vehicle $vehicle): self
    {
        return new self(
            id: $vehicle->getId(),
            brand: $vehicle->getBrand(),
            model: $vehicle->getModel(),
            year: $vehicle->getYear(),
            logs: $vehicle->getVehicleLogs()->toArray(),
        );
    }
}
