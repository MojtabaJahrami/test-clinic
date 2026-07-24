<?php

namespace App\Console\Commands;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Notifications\AppointmentReminder;
use Illuminate\Console\Command;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:remind';
    protected $description = 'ارسال یادآوری ۲۴ ساعته نوبت‌ها';

    public function handle(): int
    {
        $tomorrow = today()->addDay();

        Appointment::whereDate('appointment_date', $tomorrow)
            ->where('status', AppointmentStatus::Confirmed->value)
            ->with('patientProfile.user')
            ->get()
            ->each(fn ($a) => $a->patientProfile?->user?->notify(new AppointmentReminder($a)));

        $this->info('یادآوری‌ها ارسال شد.');
        return self::SUCCESS;
    }
}
