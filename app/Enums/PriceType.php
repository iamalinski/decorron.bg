<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PriceType: string implements HasLabel
{
    case Fixed = 'fixed';
    case From = 'from';
    case Range = 'range';
    case OnRequest = 'request';

    public function getLabel(): string
    {
        return match ($this) {
            self::Fixed => 'Фиксирана цена',
            self::From => 'Цена „от“',
            self::Range => 'Ценови диапазон',
            self::OnRequest => 'По запитване',
        };
    }
}
