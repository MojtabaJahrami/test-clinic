<?php

namespace App\Models;

use App\Enums\Frequency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecurringPattern extends Model
{
    protected $fillable = [
        'doctor_profile_id', 'patient_profile_id', 'frequency',
        'interval', 'occurrences', 'start_date', 'end_date', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'frequency'   => Frequency::class,
            'interval'    => 'integer',
            'occurrences' => 'integer',
            'start_date'  => 'date',
            'end_date'    => 'date',
            'is_active'   => 'boolean',
        ];
    }

    public function doctorProfile(): BelongsTo  { return $this->belongsTo(DoctorProfile::class); }
    public function patientProfile(): BelongsTo { return $this->belongsTo(PatientProfile::class); }
    public function appointments(): HasMany     { return $this->hasMany(Appointment::class); }
}
