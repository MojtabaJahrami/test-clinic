<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'appointment_id', 'doctor_profile_id', 'patient_profile_id',
        'rating', 'comment', 'is_approved', 'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'rating'      => 'integer',
            'is_approved' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function appointment(): BelongsTo    { return $this->belongsTo(Appointment::class); }
    public function doctorProfile(): BelongsTo  { return $this->belongsTo(DoctorProfile::class); }
    public function patientProfile(): BelongsTo { return $this->belongsTo(PatientProfile::class); }

    public function scopeApproved($q) { return $q->where('is_approved', true); }
}
