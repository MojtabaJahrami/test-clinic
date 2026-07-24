@props([
    'variant' => 'primary',   // primary | outline | ghost | teal | dark
    'size'    => 'md',        // sm | md | lg
    'href'    => null,
    'icon'    => null,
    'loadingTarget' => null,
])

@php
    $variants = [
        'primary' => 'bg-accent text-white hover:brightness-105 shadow-ocean-sm',
        'outline' => 'bg-white text-navy border border-border hover:border-accent hover:text-accent',
        'ghost'   => 'bg-transparent text-navy hover:bg-soft',
        'teal'    => 'bg-teal text-white hover:brightness-105 shadow-ocean-sm',
        'dark'    => 'bg-navy text-white hover:brightness-125 shadow-ocean-sm',
    ];
    $sizes = [
        'sm' => 'text-sm px-4 py-2 gap-1.5',
        'md' => 'text-sm px-6 py-3 gap-2',
        'lg' => 'text-base px-8 py-4 gap-2.5',
    ];
    $base = "inline-flex items-center justify-center font-semibold rounded-[var(--radius-btn)]
             transition-all duration-200 hover:scale-[1.02] active:scale-[0.97]
             focus:outline-none focus:ring-4 focus:ring-accent/20
             disabled:opacity-50 disabled:pointer-events-none whitespace-nowrap";
    $classes = "$base {$variants[$variant]} {$sizes[$size]}";
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }}
    @if($href) href="{{ $href }}" wire:navigate @endif
    {{ $attributes->merge(['class' => $classes]) }}
>
    @if($loadingTarget)
        <svg wire:loading wire:target="{{ $loadingTarget }}" class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"/>
        </svg>
    @endif
    @if($icon)
        <span @if($loadingTarget) wire:loading.remove wire:target="{{ $loadingTarget }}" @endif>{!! $icon !!}</span>
    @endif
    <span>{{ $slot }}</span>
</{{ $tag }}>
