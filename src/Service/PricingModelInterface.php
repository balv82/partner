<?php

namespace App\Service;

interface PricingModelInterface
{
    public function getPrice(): float;
    public function getCost(): float;
    public function getAmount(): float;
}