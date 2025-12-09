<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;
class UpdateOrderRequestDto
{

    #[Assert\NotBlank(allowNull: true)]
    private  string $brand;
    #[Assert\NotBlank(allowNull: true)]

    private  string $model;
    #[Assert\NotBlank(allowNull: true)]
    #[Assert\Range(
        notInRangeMessage: 'Insert correct year',
        min: 1800,
        max: 2100
    )]
    private   int $year;

    /**
     * @param string $brand
     * @param string $model
     * @param int|string $year
     */
    public function __construct(string $brand, string $model, int|string $year)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = (int) $year;
    }

    public function getBrand(): string
    {
        return $this->brand;
    }

    public function getModel(): string
    {
        return $this->model;
    }

    public function getYear(): int
    {
        return $this->year;
    }


}
