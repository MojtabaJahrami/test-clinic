@props([
    'variant' => 'soft',   // soft | teal | accent | navy | outline
    'dot' => false,
])
@php
    $variants = [
        'soft'    => 'bg-soft text-navy',
        'teal'    => 'bg-teal/10 text-teal',
        'accent'  => 'bg-accent/10 text-accent',
        'navy'    => 'bg-navy text-white',
        'outline' => 'bg-white text-secondary border border-border',
    ];
@endphp
<span {{ $attributes->merge([
    'class' => "inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full {$variants[$variant]}"
]) }}>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
    @endif
    {{ $slot }}
</span>
