<?php

namespace App\Models;

use BokshornIt\FilamentActivityTimeline\Contracts\ProvidesActivityTitle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorProfile extends Model implements ProvidesActivityTitle
{
    protected $fillable = [
        'user_id', 'specialty_id', 'medical_license_number',
        'visit_fee', 'bio', 'average_rating', 'reviews_count', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'visit_fee'      => 'integer',
            'average_rating' => 'decimal:2',
            'reviews_count'  => 'integer',
            'is_active'      => 'boolean',
        ];
    }

    public function user(): BelongsTo        { return $this->belongsTo(User::class); }
    public function specialty(): BelongsTo    { return $this->belongsTo(Specialty::class); }

    /**
     * نام پزشک در گزارش فعالیت‌های نوبت (نمایش doctor_profile_id به‌جای شناسه).
     */
    public function activityTitle(): ?string
    {
        $name = $this->user?->name;
        $specialty = $this->specialty?->name;

        return trim(($name ?? '') . ($specialty ? ' (' . $specialty . ')' : ''))
            ?: null;
    }

    public function schedules(): HasMany         { return $this->hasMany(Schedule::class); }
    public function scheduleOverrides(): HasMany { return $this->hasMany(ScheduleOverride::class); }
    public function appointments(): HasMany      { return $this->hasMany(Appointment::class); }
    public function waitingLists(): HasMany      { return $this->hasMany(WaitingList::class); }
    public function reviews(): HasMany           { return $this->hasMany(Review::class); }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('is_approved', true)->latest('approved_at');
    }

    public function scopeActive($q) { return $q->where('is_active', true); }

    public function recalculateRating(): void
    {
        $approved = $this->reviews()->where('is_approved', true);
        $this->update([
            'average_rating' => round((float) $approved->avg('rating'), 2),
            'reviews_count'  => $approved->count(),
        ]);
    }
}
