<?php

namespace App\Enum;

enum GameStatus: string
{
    case Created = "created";
    case Started = "started";
    case Ended = "ended";
    case Canceled = "canceled";
}