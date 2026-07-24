<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending  = 'pending';
    case Paid     = 'paid';
    case Refunded = 'refunded';
    case Failed   = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending  => 'در انتظار پرداخت',
            self::Paid     => 'پرداخت شده',
            self::Refunded => 'مسترد شده',
            self::Failed   => 'ناموفق',
        };
    }
}
