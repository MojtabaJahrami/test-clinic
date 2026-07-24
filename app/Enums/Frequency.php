<?php

namespace App\Enums;

enum Frequency: string
{
    case Daily  = 'daily';
    case Weekly = 'weekly';

    public function label(): string
    {
        return match ($this) {
            self::Daily  => 'روزانه',
            self::Weekly => 'هفتگی',
        };
    }
}
