<?php

namespace App\Support;

class Format
{
    public static function rupiah(int|float|null $nominal): string
    {
        return 'Rp' . number_format((int) ($nominal ?? 0), 0, ',', '.');
    }

    public static function berat(int|float|string|null $kg): string
    {
        return number_format((float) ($kg ?? 0), 2, ',', '.') . ' kg';
    }
}
