<?php

namespace App\Models;

use App\Enums\TransactionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    protected $fillable = [
        'appointment_id', 'payment_id', 'amount',
        'gateway', 'gateway_reference', 'status', 'paid_at', 'meta',
    ];

    protected function casts(): array
    {
        return [
            'amount'  => 'integer',
            'status'  => TransactionStatus::class,
            'paid_at' => 'datetime',
            'meta'    => 'array',
        ];
    }

    public function appointment(): BelongsTo { return $this->belongsTo(Appointment::class); }
    public function payment(): BelongsTo     { return $this->belongsTo(Payment::class); }
}
