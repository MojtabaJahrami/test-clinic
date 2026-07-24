<?php

namespace App\Enums;

enum Role: string
{
    case Admin     = 'admin';
    case Doctor    = 'doctor';
    case Secretary = 'secretary';
    case Nurse     = 'nurse';
    case Patient   = 'patient';

    public function label(): string
    {
        return match ($this) {
            self::Admin     => 'مدیر کلینیک',
            self::Doctor    => 'پزشک',
            self::Secretary => 'منشی',
            self::Nurse     => 'پرستار',
            self::Patient   => 'بیمار',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn ($c) => [$c->value => $c->label()])
            ->toArray();
    }
}
