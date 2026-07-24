<?php

namespace App\Livewire;

use App\Models\DoctorProfile;
use App\Models\Specialty;
use App\Services\SlotService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.guest', ['title' => 'پزشکان'])]
class DoctorList extends Component
{
    use WithPagination;

    #[Url] public string $search = '';
    #[Url] public ?int $specialty = null;
    #[Url] public bool $availableToday = false;

    public function updating($name): void
    {
        $this->resetPage();
    }

    public function render()
    {
        // روز هفته‌ی امروز بر اساس کانونشن Schedule (0=شنبه..6=جمعه)
        $todayDow = SlotService::dayOfWeek(now());

        $doctors = DoctorProfile::active()
            ->with(['user', 'specialty'])
            ->when($this->specialty, fn ($q) => $q->where('specialty_id', $this->specialty))
            ->when($this->search, fn ($q) => $q->whereHas('user',
                fn ($u) => $u->where('name', 'like', "%{$this->search}%")))
            ->when($this->availableToday, fn ($q) => $q->whereHas('schedules',
                fn ($s) => $s->where('day_of_week', $todayDow)->where('is_active', true)))
            ->orderByDesc('average_rating')
            ->paginate(9);

        return view('livewire.doctor-list', [
            'doctors'     => $doctors,
            'specialties' => Specialty::all(),
        ]);
    }
}
