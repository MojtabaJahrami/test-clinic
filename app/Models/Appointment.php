<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use BokshornIt\FilamentActivityTimeline\Contracts\ProvidesActivityTitle;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Appointment extends Model implements ProvidesActivityTitle
{
    use LogsActivity;

    protected $fillable = [
        'doctor_profile_id', 'patient_profile_id', 'schedule_id', 'recurring_pattern_id',
        'appointment_date', 'start_time', 'end_time', 'status',
        'notes', 'medical_notes', 'guest_name', 'guest_mobile',
        'discount_amount', 'cancellation_reason',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'status'           => AppointmentStatus::class,
            'discount_amount'  => 'integer',
        ];
    }

    public function doctorProfile(): BelongsTo   { return $this->belongsTo(DoctorProfile::class); }
    public function patientProfile(): BelongsTo  { return $this->belongsTo(PatientProfile::class); }
    public function schedule(): BelongsTo        { return $this->belongsTo(Schedule::class); }
    public function recurringPattern(): BelongsTo{ return $this->belongsTo(RecurringPattern::class); }

    public function payments(): HasMany     { return $this->hasMany(Payment::class); }
    public function transactions(): HasMany { return $this->hasMany(Transaction::class); }
    public function vitalSigns(): HasMany   { return $this->hasMany(VitalSign::class); }
    public function review(): HasOne        { return $this->hasOne(Review::class); }

    public function medicalDocuments(): MorphMany
    {
        return $this->morphMany(MedicalDocument::class, 'documentable');
    }

    public function scopeToday($q)      { return $q->whereDate('appointment_date', today()); }
    public function scopeBlocking($q)   { return $q->whereIn('status', AppointmentStatus::blocking()); }
    public function scopeForDoctor($q, int $id) { return $q->where('doctor_profile_id', $id); }
    public function scopeActive($q)
    {
        return $q->whereIn('status', [
            AppointmentStatus::Pending->value,
            AppointmentStatus::Confirmed->value,
        ]);
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse(
            $this->appointment_date->format('Y-m-d') . ' ' . $this->start_time
        );
    }

    public function endsAt(): Carbon
    {
        return Carbon::parse(
            $this->appointment_date->format('Y-m-d') . ' ' . $this->end_time
        );
    }

    public function isCancellableByPatient(): bool
    {
        return in_array($this->status, [AppointmentStatus::Pending, AppointmentStatus::Confirmed], true)
            && now()->diffInHours($this->startsAt(), false) >= 24;
    }

    public function payableAmount(): int
    {
        $fee = (int) ($this->doctorProfile?->visit_fee ?? 0);
        return max(0, $fee - (int) $this->discount_amount);
    }

    /**
     * عنوان نوبت در گزارش فعالیت‌ها (صفحه‌ی رویدادها و تایم‌لاین).
     */
    public function activityTitle(): ?string
    {
        $patient = $this->patientProfile?->user?->name
            ?? $this->guest_name;

        return 'نوبت #' . $this->id . ($patient ? ' — ' . $patient : '');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'appointment_date', 'start_time', 'end_time', 'status',
                'notes', 'medical_notes', 'discount_amount', 'cancellation_reason',
                'doctor_profile_id', 'patient_profile_id',
                'guest_name', 'guest_mobile',
            ])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('appointment');
    }
}
