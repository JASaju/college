<?php

namespace App\Support;

use Carbon\CarbonInterface;

class Bn
{
    /** Convert Latin digits to Bangla digits. */
    public static function digits(string|int|float|null $value): string
    {
        return str_replace(range(0, 9), ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'], (string) $value);
    }

    public static function date(?CarbonInterface $date): string
    {
        return $date ? self::digits($date->format('d-m-Y')) : '';
    }
}
