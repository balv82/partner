<?php

namespace App\Service;

class PricingModelManager
{
    public function create(string $model): PricingModelInterface
    {
        if ($model === 'fixed') {
            return new FixedPricingModel();
        } else if ($model === 'dynamic') {
            return new DynamicPricingModel();
        }
        throw new \Exception('Pricing model "' . $model . '" is not recognized');
    }
}