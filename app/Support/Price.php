<?php

namespace App\Support;

/**
 * Formats prices in euro following Bulgarian conventions: "1 250 €", "49,90 €".
 */
class Price
{
    public const NBSP = "\u{00A0}";

    public static function amount(float|int|string|null $value): string
    {
        $value = (float) $value;
        $decimals = fmod($value, 1.0) === 0.0 ? 0 : 2;

        return number_format($value, $decimals, ',', self::NBSP);
    }

    public static function euro(float|int|string|null $value): string
    {
        return self::amount($value).self::NBSP.'€';
    }

    /** Machine format for structured data, e.g. "150.00". */
    public static function machine(float|int|string|null $value): string
    {
        return number_format((float) $value, 2, '.', '');
    }
}
