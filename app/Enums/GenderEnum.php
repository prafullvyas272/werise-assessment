<?php

namespace App\Enums;

use App\Traits\EnumToArray;
use Filament\Support\Contracts\HasLabel;
use Illuminate\Support\Str;

enum GenderEnum : string implements HasLabel
{
    use EnumToArray;

    case Male="m";
    case Female="f";
    case IdRatherNotToSay="n";
    case Other="o";


    public function getLabel(): ?string
    {
        return Str::headline($this->name);
    }
}
