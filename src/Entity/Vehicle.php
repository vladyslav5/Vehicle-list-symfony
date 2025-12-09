<?php

namespace App\Entity;

use App\Repository\VehicleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\ObjectMapper\Attribute\Map;

#[ORM\Entity(repositoryClass: VehicleRepository::class)]
class Vehicle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Map(if: false)]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $brand = null;

    #[ORM\Column(length: 255)]
    private ?string $model = null;

    #[ORM\Column]
    private ?int $year = null;

    /**
     * @var Collection<int, VehicleLog>
     */

    #[Map(if: false)]
    #[ORM\OneToMany(targetEntity: VehicleLog::class, mappedBy: 'vehicle')]
    private Collection $vehicleLogs;

    public function __construct()
    {
        $this->vehicleLogs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getBrand(): ?string
    {
        return $this->brand;
    }

    public function setBrand(string $brand): static
    {
        $this->brand = $brand;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function setModel(string $model): static
    {
        $this->model = $model;

        return $this;
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function setYear(int $year): static
    {
        $this->year = $year;

        return $this;
    }

    /**
     * @return Collection<int, VehicleLog>
     */
    public function getVehicleLogs(): Collection
    {
        return $this->vehicleLogs;
    }

    public function addVehicleLog(VehicleLog $vehicleLog): static
    {
        if (!$this->vehicleLogs->contains($vehicleLog)) {
            $this->vehicleLogs->add($vehicleLog);
            $vehicleLog->setVehicle($this);
        }

        return $this;
    }

    public function removeVehicleLog(VehicleLog $vehicleLog): static
    {
        if ($this->vehicleLogs->removeElement($vehicleLog)) {
            // set the owning side to null (unless already changed)
            if ($vehicleLog->getVehicle() === $this) {
                $vehicleLog->setVehicle(null);
            }
        }

        return $this;
    }
}
