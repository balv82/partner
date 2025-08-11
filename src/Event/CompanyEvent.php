<?php

namespace App\Event;

use App\Entity\Company;
use Symfony\Contracts\EventDispatcher\Event;

class CompanyEvent extends Event
{
    public function __construct(private readonly Company $company)
    {
    }

    public function getCompany(): Company
    {
        return $this->company;
    }

}