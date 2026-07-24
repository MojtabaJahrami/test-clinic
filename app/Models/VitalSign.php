<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VitalSign extends Model
{
    protected $fillable = [
        'appointment_id', 'recorded_by',
        'blood_pressure', 'temperature', 'weight', 'blood_sugar', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'temperature' => 'decimal:1',
            'weight'      => 'decimal:2',
            'blood_sugar' => 'integer',
        ];
    }

    public function appointment(): BelongsTo { return $this->belongsTo(Appointment::class); }
    public function recordedBy(): BelongsTo  { return $this->belongsTo(User::class, 'recorded_by'); }
}
