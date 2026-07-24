<?php

namespace App\Livewire;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest', ['title' => 'اتاق انتظار'])]
class WaitingRoom extends Component
{
    public function render()
    {
        $appointments = Appointment::today()
            ->where('status', AppointmentStatus::Confirmed->value)
            ->orderBy('start_time')
            ->with(['doctorProfile.user', 'patientProfile.user'])
            ->get();

        // اولین نوبت در صف = نوبتی که اکنون در حال ویزیت (یا نزدیک‌ترین) است.
        $current = $appointments->first();

        return view('livewire.waiting-room', compact('appointments', 'current'));
    }
}
