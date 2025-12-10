<?php

namespace App\Entity;

use App\Enum\ActionEnum;
use App\Repository\VehicleLogRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\ObjectMapper\Attribute\Map;
use Symfony\Component\Serializer\Attribute\Ignore;
use Symfony\Component\Serializer\Attribute\SerializedName;

#[ORM\Entity(repositoryClass: VehicleLogRepository::class)]
class VehicleLog
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'vehicleLogs')]
    #[ORM\JoinColumn(name: "vehicle_id", referencedColumnName: "id", nullable: true,onDelete: 'SET NULL')]
    #[Ignore]
    #[Map(if: false)]
    private ?Vehicle $vehicle = null;

    #[ORM\Column(enumType: ActionEnum::class)]
    private ?ActionEnum $action = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $created_at = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getVehicle(): ?Vehicle
    {
        return $this->vehicle;
    }

    public function setVehicle(?Vehicle $vehicle): static
    {
        $this->vehicle = $vehicle;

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

    #[SerializedName("created_at")]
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
