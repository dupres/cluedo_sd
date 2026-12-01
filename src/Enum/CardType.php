<?php

namespace App\Enum;

enum CardType: string
{
    case Monster = "monster";
    case Place = "place";
    case Suspect = "suspect";
    case Item = "item";
    case Destination = "destination";

    public function isClue(): bool
    {
        return $this === self::Monster || $this === self::Place || $this === self::Suspect;
    }

    public function isItem(): bool
    {
        return $this === self::Item;
    }

    public function isDestination(): bool
    {
        return $this === self::Destination;
    }
}