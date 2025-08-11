<?php

namespace App\Service;

class FixedPricingModel implements PricingModelInterface
{
    public function getPrice(): float
    {
        return 0;
    }

    public function getCost(): float
    {
        return 0;
    }

    public function getAmount(): float
    {
        return 0;
    }
}