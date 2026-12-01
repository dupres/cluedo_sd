<?php

namespace App\Enum;

enum CardType: string
{
    case Monster = "monster";
    case Place = "place";
    case Suspect = "suspect";
    case Object = "object";
    case Destination = "destination";

    function isClue(): bool
    {
        return $this === self::Monster || $this === self::Place || $this === self::Suspect;
    }
}