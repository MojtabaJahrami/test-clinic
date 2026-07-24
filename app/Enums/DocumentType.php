<?php

namespace App\Enums;

enum DocumentType: string
{
    case Lab          = 'lab';
    case Imaging      = 'imaging';
    case Letter       = 'letter';
    case Prescription = 'prescription';
    case Other        = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Lab          => 'آزمایش',
            self::Imaging      => 'تصویربرداری',
            self::Letter       => 'نامه پزشک',
            self::Prescription => 'نسخه',
            self::Other        => 'سایر',
        };
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->toArray();
    }
}
