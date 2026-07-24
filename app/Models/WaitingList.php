<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaitingList extends Model
{
    protected $fillable = [
        'patient_profile_id', 'doctor_profile_id',
        'preferred_date', 'priority', 'notified_at',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'priority'       => 'integer',
            'notified_at'    => 'datetime',
        ];
    }

    public function patientProfile(): BelongsTo { return $this->belongsTo(PatientProfile::class); }
    public function doctorProfile(): BelongsTo  { return $this->belongsTo(DoctorProfile::class); }

    public function scopeWaiting($q) { return $q->whereNull('notified_at'); }
}
