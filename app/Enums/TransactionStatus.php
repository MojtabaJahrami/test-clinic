<?php

namespace App\Enums;

enum TransactionStatus: string
{
    case Pending = 'pending';
    case Success = 'success';
    case Failed  = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'در جریان',
            self::Success => 'موفق',
            self::Failed  => 'ناموفق',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Success => 'success',
            self::Failed  => 'danger',
        };
    }
}
