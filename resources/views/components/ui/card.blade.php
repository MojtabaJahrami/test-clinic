@props([
    'hover' => true,
    'padding' => 'p-6 md:p-7',
])
<div {{ $attributes->merge([
    'class' => "bg-surface rounded-[var(--radius-card)] border border-border shadow-ocean $padding
                transition-all duration-300 "
             . ($hover ? 'hover:-translate-y-1 hover:shadow-ocean-lg' : '')
]) }}>
    {{ $slot }}
</div>
