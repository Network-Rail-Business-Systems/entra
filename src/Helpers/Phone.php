<?php

namespace NetworkRailBusinessSystems\Entra\Helpers;

use Illuminate\Support\Str;

class Phone
{
    public static function parse(?string $number): ?string
    {
        if ($number === null) {
            return null;
        }

        $number = Str::of($number)->numbers();

        if ($number->isEmpty() === true) {
            return null;
        }

        $number = $number
            ->replaceStart('44', '0')
            ->replaceStart('00', '0');

        return $number->length() === 11
            ? $number->toString()
            : null;
    }
}
