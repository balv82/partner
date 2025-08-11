<?php

namespace App\DTO;

use Symfony\Component\Validator\Constraints as Assert;


class ProductInput implements InputInterface
{
    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Length(max: 64, groups: ['create', 'update'])]
    private ?string $name = null;

    #[Assert\Length(max: 4096, groups: ['create', 'update'])]
    private ?string $shortDescription = null;

    #[Assert\Length(max: 4096, groups: ['create', 'update'])]
    private ?string $description = null;

    #[Assert\NotBlank(groups: ['create'])]
    private ?string $pricingModel = null;

    #[Assert\NotBlank(groups: ['create'])]
    private ?string $price = null;

    #[Assert\NotBlank(groups: ['create'])]
    private ?string $cost = null;

    private ?string $category = null;

    #[Assert\NotBlank(groups: ['create'])]
    #[Assert\Choice(choices: [0, 1], groups: ['create', 'update'])]
    private ?int $type = 0;

    private ?bool $estimable = false;

    private ?string $unit = null;

    private ?array $data = [];


    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     */
    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    /**
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * @param string|null $description
     */
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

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
     * @return string|null
     */
    public function getCost(): ?string
    {
        return $this->cost;
    }

    /**
     * @param string|null $cost
     */
    public function setCost(?string $cost): void
    {
        $this->cost = $cost;
    }

    /**
     * @return int|null
     */
    public function getType(): ?int
    {
        return $this->type;
    }

    /**
     * @param int|null $type
     */
    public function setType(?int $type): void
    {
        $this->type = $type;
    }

    /**
     * @return bool|null
     */
    public function isEstimable(): ?bool
    {
        return $this->estimable;
    }

    /**
     * @param bool|null $estimable
     */
    public function setEstimable(?bool $estimable): void
    {
        $this->estimable = $estimable;
    }

    /**
     * @return string|null
     */
    public function getUnit(): ?string
    {
        return $this->unit;
    }

    /**
     * @param string|null $unit
     */
    public function setUnit(?string $unit): void
    {
        $this->unit = $unit;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): void
    {
        $this->category = $category;
    }

    public function getPricingModel(): ?string
    {
        return $this->pricingModel;
    }

    public function setPricingModel(?string $pricingModel): void
    {
        $this->pricingModel = $pricingModel;
    }

    public function getData(): ?array
    {
        return $this->data;
    }

    public function setData(?array $data): void
    {
        $this->data = $data;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function setShortDescription(?string $shortDescription): void
    {
        $this->shortDescription = $shortDescription;
    }
}