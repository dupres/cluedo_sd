<?php

namespace App\Dto;

use App\Enum\GameStatus;
use Symfony\Component\Validator\Constraints as Assert;

class GameFilter
{
    #[Assert\Date]
    public ?string $createdAt = null;

    public ?GameStatus $status = null;

    #[Assert\PositiveOrZero()]
    public ?int $playersCount = null;

    #[Assert\Date]
    public ?string $startedAt = null;

    #[Assert\Date]
    public ?string $endedAt = null;
    
    #[Assert\PositiveOrZero]
    public ?int $rounds = null;

    #[Assert\Choice(['true','false','1','0'])]
    public ?string $isFinished = null;
}