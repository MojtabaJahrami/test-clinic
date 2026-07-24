<div wire:poll.15s class="bg-navy min-h-screen">
    <div class="max-w-5xl mx-auto px-6 py-12">
        {{-- سربرگ --}}
        <div class="text-center mb-10 animate-fade-in-up">
            <x-ui.badge variant="navy" :dot="true" class="!bg-white/15 !text-white mb-4">پخش زنده</x-ui.badge>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">اتاق انتظار کلینیک</h1>
            <p class="text-white/60 mt-2 font-fa-num">{{ \App\Support\Jalali::dateTime(now()) }}</p>
        </div>

        {{-- کارت‌های وضعیت فعلی --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-10">
            <div class="bg-white/10 backdrop-blur rounded-[var(--radius-card)] p-6 text-center">
                <div class="text-white/60 text-sm">در حال ویزیت</div>
                <div class="text-5xl font-extrabold text-white mt-2 font-fa-num">
                    {{ $current?->start_time ?? '—' }}
                </div>
                <div class="text-white/60 text-sm mt-2">{{ $current?->doctorProfile?->user?->name ?? 'در انتظار' }}</div>
            </div>
            <div class="bg-teal/20 backdrop-blur rounded-[var(--radius-card)] p-6 text-center ring-1 ring-teal/40">
                <div class="text-white/60 text-sm">نفرات در صف</div>
                <div class="text-5xl font-extrabold text-white mt-2 font-fa-num">{{ $appointments->count() }}</div>
                <div class="text-white/60 text-sm mt-2">بیمار</div>
            </div>
            <div class="bg-white/10 backdrop-blur rounded-[var(--radius-card)] p-6 text-center">
                <div class="text-white/60 text-sm">انتظار تخمینی</div>
                <div class="text-5xl font-extrabold text-white mt-2 font-fa-num">{{ $appointments->count() * 15 }}′</div>
                <div class="text-white/60 text-sm mt-2">دقیقه</div>
            </div>
        </div>

        {{-- لیست صف --}}
        <div class="space-y-3">
            @forelse ($appointments as $index => $a)
                <div wire:key="apt-{{ $a->id }}"
                     class="bg-white/10 backdrop-blur rounded-2xl p-4 md:p-5 flex items-center justify-between
                            animate-fade-in-up hover:bg-white/15 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center
                                    text-lg font-extrabold text-accent font-fa-num shrink-0">
                            {{ $index + 1 }}
                        </div>
                        <div>
                            <p class="text-white font-bold font-fa-num">{{ $a->start_time }}</p>
                            <p class="text-white/60 text-sm">دکتر {{ $a->doctorProfile->user->name }}</p>
                        </div>
                    </div>
                    <span class="text-white/80 font-semibold">
                        {{ \Illuminate\Support\Str::limit($a->patientProfile?->user?->name ?? $a->guest_name, 14) }}
                    </span>
                </div>
            @empty
                <div class="bg-white/5 rounded-[var(--radius-card)] p-16 text-center">
                    <div class="text-5xl mb-4">🌿</div>
                    <p class="text-white/70 text-lg">در حال حاضر بیماری در صف انتظار نیست.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
