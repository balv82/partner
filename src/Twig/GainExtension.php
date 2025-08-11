<?php

namespace App\Twig;

use Twig\Environment;
use Twig\Extension\AbstractExtension;
use Twig\Extra\Intl\IntlExtension;
use Twig\TwigFilter;

class GainExtension extends AbstractExtension
{
    public function getFilters()
    {
        return [
            new TwigFilter('gain', [$this, 'formatGain'], [
                'needs_environment' => true
            ])
        ];
    }

    public function formatGain(Environment $env, $number)
    {
        $filter = $env->getExtension(IntlExtension::class);
        $formatted = $filter->formatCurrency($number, 'CHF');
        if ($number < 0) {
            return '<span class="text-danger">- ' . $formatted . '</span>';
        } else {
            return '<span class="text-success">+ ' . $formatted . '</span>';
        }
    }
}