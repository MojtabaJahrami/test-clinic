<?php

namespace App\Models;

use BokshornIt\FilamentActivityTimeline\Contracts\ProvidesActivityTitle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class PatientProfile extends Model implements ProvidesActivityTitle
{
    protected $fillable = [
        'user_id', 'birth_date', 'blood_group',
        'insurance_type', 'medical_history',
    ];

    protected function casts(): array
    {
        return ['birth_date' => 'date'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    /**
     * نام بیمار در گزارش فعالیت‌های نوبت (نمایش patient_profile_id به‌جای شناسه).
     */
    public function activityTitle(): ?string
    {
        return $this->user?->name;
    }

    public function appointments(): HasMany  { return $this->hasMany(Appointment::class); }
    public function waitingLists(): HasMany  { return $this->hasMany(WaitingList::class); }
    public function reviews(): HasMany       { return $this->hasMany(Review::class); }

    public function medicalDocuments(): MorphMany
    {
        return $this->morphMany(MedicalDocument::class, 'documentable');
    }
}
