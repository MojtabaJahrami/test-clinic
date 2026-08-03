@props([
    'appointment',
    'position' => null,     // شماره‌ی نوبت در صف
    'state' => 'queued',    // queued | current | next
])
@php
    $patient = $appointment->patientProfile?->user?->name ?? $appointment->guest_name ?? 'مهمان';

    $wrapper = match ($state) {
        'current' => 'bg-teal/20 ring-1 ring-teal/50',
        'next'    => 'bg-white/15 ring-1 ring-white/20',
        default   => 'bg-white/10 hover:bg-white/15',
    };
    $bubble = $state === 'current' ? 'bg-teal text-white' : 'bg-white/10 text-accent';
@endphp

<div {{ $attributes->merge([
    'class' => "rounded-2xl p-4 md:p-5 flex items-center justify-between gap-4
                transition-colors animate-fade-in-up $wrapper",
]) }}>
    <div class="flex items-center gap-4 min-w-0">
        <div class="w-12 h-12 rounded-2xl flex items-center justify-center shrink-0
                    text-lg font-extrabold font-fa-num {{ $bubble }}">
            {{ $position ?? '—' }}
        </div>
        <div class="min-w-0">
            <p class="text-white font-bold font-fa-num">
                {{ \Illuminate\Support\Str::of($appointment->start_time)->substr(0, 5) }}
                <span class="text-white/40 font-normal">تا</span>
                {{ \Illuminate\Support\Str::of($appointment->end_time)->substr(0, 5) }}
            </p>
            <p class="text-white/70 text-sm truncate">{{ $patient }}</p>
        </div>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        @if ($state === 'current')
            <x-ui.badge :dot="true" class="!bg-teal !text-white">در حال ویزیت</x-ui.badge>
        @elseif ($state === 'next')
            <x-ui.badge class="!bg-white/20 !text-white">نفر بعدی</x-ui.badge>
        @else
            <x-ui.badge class="!bg-white/10 !text-white/70">{{ $appointment->status->label() }}</x-ui.badge>
        @endif
    </div>
</div>
