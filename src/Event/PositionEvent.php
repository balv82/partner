<?php

namespace App\Event;

use App\Entity\Company;
use App\Entity\Position;
use Symfony\Contracts\EventDispatcher\Event;

class PositionEvent extends Event
{
    public function __construct(private readonly Position $position)
    {
    }

    public function getPosition(): Position
    {
        return $this->position;
    }

}