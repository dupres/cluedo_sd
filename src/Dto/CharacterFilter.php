<?php

namespace App\Dto;

use App\Enum\ItemType;

class CharacterFilter
{
    public ?string $name = null;
    public ?string $favoriteItemType = null;
}

