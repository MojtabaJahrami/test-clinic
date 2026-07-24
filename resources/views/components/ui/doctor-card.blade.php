@props([
    'doctor',          // DoctorProfile
    'availableToday' => false,
    'nextTime' => null,
])

<x-ui.card class="group flex flex-col text-center animate-pop-in">
    {{-- تصویر/آواتار --}}
    <div class="relative mx-auto">
        <div class="w-24 h-24 rounded-full bg-soft ring-4 ring-transparent group-hover:ring-accent/30
                    transition-all duration-300 overflow-hidden flex items-center justify-center">
            @if($doctor->user->avatar_path ?? false)
                <img src="{{ asset('storage/'.$doctor->user->avatar_path) }}"
                     alt="دکتر {{ $doctor->user->name }}" class="w-full h-full object-cover">
            @else
                <span class="text-3xl font-extrabold text-accent">
                    {{ mb_substr($doctor->user->name, 0, 1) }}
                </span>
            @endif
        </div>
        @if($availableToday)
            <span class="absolute -bottom-1 right-1/2 translate-x-1/2">
                <x-ui.badge variant="teal" :dot="true">امروز نوبت دارد</x-ui.badge>
            </span>
        @endif
    </div>

    <h3 class="text-lg font-bold text-navy mt-5">دکتر {{ $doctor->user->name }}</h3>
    <p class="text-sm text-secondary mt-1">{{ $doctor->specialty->name }}</p>

    {{-- امتیاز --}}
    <div class="flex items-center justify-center gap-2 mt-3">
        <x-ui.star-rating :rating="$doctor->average_rating" />
        <span class="text-sm text-secondary font-fa-num">({{ $doctor->reviews_count }})</span>
    </div>

    {{-- اطلاعات تکمیلی (نزدیک‌ترین نوبت) --}}
    @if($nextTime)
        <div class="flex items-center justify-center gap-4 mt-4 text-xs text-secondary">
            <span class="flex items-center gap-1">
                <svg class="w-4 h-4 text-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                نزدیک‌ترین: {{ $nextTime }}
            </span>
        </div>
    @endif

    <div class="mt-6 pt-5 border-t border-border">
        <x-ui.button :href="route('doctors.show', $doctor)" variant="primary" size="md" class="w-full">
            رزرو نوبت
        </x-ui.button>
    </div>
</x-ui.card>
