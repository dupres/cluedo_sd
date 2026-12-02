<?php

namespace App\Enum;

enum CardType: string
{
    case Monster = "monster";
    case Place = "place";
    case Suspect = "suspect";
    case Item = "item";
    case Destination = "destination";
}