<?php

namespace App\Livewire;

use App\Models\DoctorProfile;
use App\Services\SlotService;
use Carbon\Carbon;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.guest')]
class DoctorShow extends Component
{
    public DoctorProfile $doctor;
    public string $selectedDate = '';
    public ?string $selectedSlot = null;

    public function mount(DoctorProfile $doctorProfile): void
    {
        $this->doctor = $doctorProfile->load(['user', 'specialty', 'approvedReviews.patientProfile.user']);
        $this->selectedDate = today()->format('Y-m-d');
    }

    /**
     * اسلات‌های خالی روز انتخاب‌شده.
     *
     * نکته: نام این computed property عمداً «availableSlots» است نه «slots».
     * در Livewire 4 تریت داخلی HandlesSlots روی Component پایه، نام «slots» را به
     * عنوان قابلیت child-slot رزرو کرده و هر متغیر view با نام slots را در یک
     * SlotProxy خالی می‌پیچد؛ در نتیجه داده‌ی ما هیچ‌وقت به view نمی‌رسید.
     */
    public function getAvailableSlotsProperty(): \Illuminate\Support\Collection
    {
        return app(SlotService::class)
            ->getAvailableSlots($this->doctor, Carbon::parse($this->selectedDate));
    }

    /**
     * انتخاب یک اسلات از میان اسلات‌های خالی.
     */
    public function selectSlot(string $start): void
    {
        // اطمینان از اینکه اسلات انتخاب‌شده در فهرست اسلات‌های خالی موجود است
        if ($this->availableSlots->contains('start', $start)) {
            $this->selectedSlot = $start;
        }
    }

    /**
     * ثبت رزرو نوبت.
     * نکته: flow کامل درگاه پرداخت و ایجاد رکورد Appointment خارج از scope
     * بازطراحی UI است؛ فعلاً یک placeholder است تا زمان پیاده‌سازی کامل.
     */
    public function book(): void
    {
        $this->validate([
            'selectedDate' => 'required|date',
            'selectedSlot' => 'required|string',
        ]);

        $this->dispatch('booking-confirmed', date: $this->selectedDate, slot: $this->selectedSlot);
    }

    public function render()
    {
        return view('livewire.doctor-show', [
            'doctor'         => $this->doctor,
            'availableSlots' => $this->availableSlots,
        ])->title('دکتر ' . $this->doctor->user->name);
    }
}
