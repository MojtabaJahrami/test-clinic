<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        'doctor_profile_id', 'day_of_week',
        'start_time', 'end_time', 'slot_duration', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'day_of_week'   => 'integer',
            'slot_duration' => 'integer',
            'is_active'     => 'boolean',
        ];
    }

    public function doctorProfile(): BelongsTo
    {
        return $this->belongsTo(DoctorProfile::class);
    }

    public const DAYS = [
        0 => 'شنبه', 1 => 'یک‌شنبه', 2 => 'دوشنبه', 3 => 'سه‌شنبه',
        4 => 'چهارشنبه', 5 => 'پنج‌شنبه', 6 => 'جمعه',
    ];

    public function dayLabel(): string
    {
        return self::DAYS[$this->day_of_week] ?? '';
    }
}
