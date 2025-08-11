<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;


class PriceOverrideInput implements InputInterface
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(max: 64, groups: ['create', 'update'])]
    private ?string $price = null;

    #[Assert\NotBlank(groups: ['create'])]
    private ?int $company = null;

    /**
     * @return string|null
     */
    public function getPrice(): ?string
    {
        return $this->price;
    }

    /**
     * @param string|null $price
     */
    public function setPrice(?string $price): void
    {
        $this->price = $price;
    }

    /**
     * @return int|null
     */
    public function getCompany(): ?int
    {
        return $this->company;
    }

    /**
     * @param int|null $company
     */
    public function setCompany(?int $company): void
    {
        $this->company = $company;
    }
}