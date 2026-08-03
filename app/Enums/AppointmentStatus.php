<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AppointmentStatus: string implements HasLabel
{
    case Pending   = 'pending';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /** قرارداد Filament\HasLabel — برای نمایش برچسب در گزارش فعالیت‌ها */
    public function getLabel(): ?string
    {
        return $this->label();
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending   => 'در انتظار',
            self::Confirmed => 'تأیید شده',
            self::Completed => 'انجام شده',
            self::Cancelled => 'لغو شده',
        };
    }

    /** رنگ Filament برای Badgeها */
    public function color(): string
    {
        return match ($this) {
            self::Pending   => 'warning',
            self::Confirmed => 'info',
            self::Completed => 'success',
            self::Cancelled => 'danger',
        };
    }

    /** وضعیت‌هایی که در محاسبه‌ی تداخل نوبت لحاظ می‌شوند */
    public static function blocking(): array
    {
        return [self::Pending->value, self::Confirmed->value];
    }

    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])->toArray();
    }
}
