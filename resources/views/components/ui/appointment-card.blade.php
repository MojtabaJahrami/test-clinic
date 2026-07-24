@props(['appointment'])

@php
    // مدل Appointment یک enum کست شده برای status دارد که ()color مقادیر Filament
    // (success/warning/danger/info) برمی‌گرداند. این مقادیر را به variant های badge نگاشت می‌کنیم.
    $colorMap = [
        'success' => 'teal',
        'danger'  => 'accent',
        'warning' => 'accent',
        'info'    => 'accent',
    ];
    $statusColor = $appointment->status?->color() ?? 'info';
    $badgeVariant = $colorMap[$statusColor] ?? 'accent';
@endphp

<x-ui.card :hover="false" class="flex items-center justify-between gap-4">
    <div class="flex items-center gap-4">
        <div class="w-14 h-14 rounded-2xl bg-soft flex flex-col items-center justify-center shrink-0">
            <span class="text-xs text-secondary">ساعت</span>
            <span class="text-base font-bold text-navy font-fa-num">{{ $appointment->start_time }}</span>
        </div>
        <div>
            <p class="font-bold text-navy">دکتر {{ $appointment->doctorProfile->user->name }}</p>
            <p class="text-sm text-secondary mt-0.5">
                {{ \App\Support\Jalali::date($appointment->appointment_date) }}
            </p>
        </div>
    </div>
    <x-ui.badge :variant="$badgeVariant">
        {{ $appointment->status->label() }}
    </x-ui.badge>
</x-ui.card>
