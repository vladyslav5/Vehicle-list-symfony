<?php

namespace App\Entity;

use App\Enum\ActionEnum;
use App\Repository\VehicleLogRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: VehicleLogRepository::class)]
class VehicleLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'vehicleLogs')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Vehicle $vehicle_id = null;

    #[ORM\Column(enumType: ActionEnum::class)]
    private ?ActionEnum $action = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVehicleId(): ?Vehicle
    {
        return $this->vehicle_id;
    }

    public function setVehicleId(?Vehicle $vehicle_id): static
    {
        $this->vehicle_id = $vehicle_id;

        return $this;
    }

    public function getAction(): ?ActionEnum
    {
        return $this->action;
    }

    public function setAction(ActionEnum $action): static
    {
        $this->action = $action;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->created_at;
    }

    public function setCreatedAt(\DateTimeImmutable $created_at): static
    {
        $this->created_at = $created_at;

        return $this;
    }
}
