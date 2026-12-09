<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class CollectsFilter
{
    #[Assert\PositiveOrZero()]
    public ?int $acquisitionRound;
}