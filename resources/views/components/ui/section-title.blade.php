@props([
    'eyebrow' => null,   // برچسب کوچک بالای عنوان
    'title',
    'subtitle' => null,
    'center' => false,
])
<div class="{{ $center ? 'text-center mx-auto max-w-2xl' : '' }} mb-10 md:mb-14">
    @if($eyebrow)
        <span class="inline-flex items-center gap-2 text-sm font-semibold text-accent
                     bg-soft px-4 py-1.5 rounded-full mb-4">
            <span class="w-1.5 h-1.5 rounded-full bg-accent"></span>
            {{ $eyebrow }}
        </span>
    @endif
    <h2 class="text-2xl md:text-4xl font-extrabold text-navy leading-tight tracking-tight">
        {{ $title }}
    </h2>
    @if($subtitle)
        <p class="text-secondary text-base md:text-lg mt-4 leading-relaxed">{{ $subtitle }}</p>
    @endif
</div>
