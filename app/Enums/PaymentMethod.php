<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Cash   = 'cash';
    case Card   = 'card';
    case Online = 'online';

    public function label(): string
    {
        return match ($this) {
            self::Cash   => 'نقدی',
            self::Card   => 'کارت‌خوان',
            self::Online => 'آنلاین',
        };
    }
}
