<?php

namespace App\Dto;
use App\Enum\ItemType;

class CardFilter
{
    public ?string $name = null;
    public ?string $type = null;
    public ?string $subtitle = null;
    public ?string $itemType = null;
}