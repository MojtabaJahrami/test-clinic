<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'appointment_id', 'recorded_by', 'amount', 'method', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'amount'  => 'integer',
            'method'  => PaymentMethod::class,
            'status'  => PaymentStatus::class,
            'paid_at' => 'datetime',
        ];
    }

    public function appointment(): BelongsTo { return $this->belongsTo(Appointment::class); }
    public function recordedBy(): BelongsTo  { return $this->belongsTo(User::class, 'recorded_by'); }
    public function transaction(): BelongsTo { return $this->belongsTo(Transaction::class); }
}
