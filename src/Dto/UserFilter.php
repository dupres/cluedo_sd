<?php

namespace App\Dto;

use App\Enum\Language;

class UserFilter
{
    public ?string $username = null;
    public ?Language $language = null;
}