<?php

namespace App\DTO;

class PositionInput implements InputInterface
{
    private int $request;
    private int $product;
    private ?string $amount = null;
    private ?array $data = [];
    private ?string $cost = null;
    private ?string $price = null;

    /**
     * @return int
     */
    public function getRequest(): int
    {
        return $this->request;
    }

    /**
     * @param int $request
     */
    public function setRequest(int $request): void
    {
        $this->request = $request;
    }

    /**
     * @return int
     */
    public function getProduct(): int
    {
        return $this->product;
    }

    /**
     * @param int $product
     */
    public function setProduct(int $product): void
    {
        $this->product = $product;
    }

    /**
     * @return float|string
     */
    public function getAmount(): float|string
    {
        return $this->amount;
    }

    /**
     * @param float $amount
     */
    public function setAmount(float $amount): void
    {
        $this->amount = $amount;
    }

    /**
     * @return float|string
     */
    public function getCost(): ?string
    {
        return $this->cost;
    }

    /**
     * @param float|string $cost
     */
    public function setCost(?string $cost): void
    {
        $this->cost = $cost;
    }

    /**
     * @return float|string
     */
    public function getPrice(): ?string
    {
        return $this->price;
    }

    /**
     * @param float|string $price
     */
    public function setPrice(?string $price): void
    {
        $this->price = $price;
    }

    /**
     * @return array|null
     */
    public function getData(): ?array
    {
        return $this->data;
    }

    /**
     * @param array|null $data
     */
    public function setData(?array $data): void
    {
        $this->data = $data;
    }
}