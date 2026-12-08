<?php

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

class ParticipationFilter
{   
    #[Assert\Choice(['true','false','1','0'])]
    public ?string $isBot = null;
    
    #[Assert\Positive()]
    public ?int $playOrder = null;

    #[Assert\Choice(['true','false','1','0'])]
    public ?string $hasWon = null;

    #[Assert\Positive()]
    public ?int $eliminatedRound = null;

    #[Assert\PositiveOrZero()]
    public ?int $cardsAcquired = null;

    #[Assert\PositiveOrZero()]
    public ?int $hypothesesCount = null;

    #[Assert\PositiveOrZero()]
    public ?int $cardsShown = null;

    #[Assert\PositiveOrZero()]
    public ?int $cardsViewed = null;

    #[Assert\PositiveOrZero()]
    public ?int $distanceWalked = null;

    #[Assert\PositiveOrZero()]
    public ?int $destinationsReached = null;

}