<div wire:poll.15s class="bg-navy min-h-screen">
    <div class="max-w-6xl mx-auto px-6 py-12">

        {{-- ============ سربرگ ============ --}}
        <div class="text-center mb-10 animate-fade-in-up">
            <x-ui.badge variant="navy" :dot="true" class="!bg-white/15 !text-white mb-4">پخش زنده</x-ui.badge>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white">اتاق انتظار کلینیک</h1>

            <div class="flex flex-wrap items-center justify-center gap-3 mt-4">
                <span class="text-white/60 font-fa-num">{{ \App\Support\Jalali::dayName(now()) }}، {{ \App\Support\Jalali::date(now()) }}</span>
                <span class="w-1 h-1 rounded-full bg-white/30"></span>
                {{-- ساعت زنده --}}
                <span x-data="{ now: '' }"
                      x-init="now = new Date().toLocaleTimeString('fa-IR', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                              setInterval(() => now = new Date().toLocaleTimeString('fa-IR', { hour: '2-digit', minute: '2-digit', second: '2-digit' }), 1000)"
                      x-text="now"
                      class="text-white font-bold font-fa-num tabular-nums"></span>
                <span class="w-1 h-1 rounded-full bg-white/30"></span>
                @if ($stats['inVisit'] > 0)
                    <x-ui.badge :dot="true" class="!bg-teal/25 !text-white">کلینیک باز است</x-ui.badge>
                @else
                    <x-ui.badge class="!bg-white/10 !text-white/60">ویزیتی در جریان نیست</x-ui.badge>
                @endif
            </div>
        </div>

        {{-- ============ آمار روز ============ --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 md:gap-4 mb-8">
            @foreach ([
                ['در حال ویزیت', $stats['inVisit'], 'اتاق فعال', 'teal'],
                ['در صف انتظار', $stats['remaining'], 'بیمار', 'accent'],
                ['انجام‌شده امروز', $stats['completed'], 'از ' . $stats['total'] . ' نوبت', 'plain'],
                ['انتظار تخمینی', $stats['wait'], 'دقیقه', 'plain'],
                ['میانگین تأخیر', $stats['avgDelay'], 'دقیقه', $stats['avgDelay'] > 15 ? 'warn' : 'plain'],
            ] as [$label, $value, $caption, $tone])
                <div class="rounded-[var(--radius-card)] p-5 text-center backdrop-blur
                            {{ match ($tone) {
                                'teal'   => 'bg-teal/20 ring-1 ring-teal/40',
                                'accent' => 'bg-accent/20 ring-1 ring-accent/40',
                                'warn'   => 'bg-warning/20 ring-1 ring-warning/40',
                                default  => 'bg-white/10',
                            } }}">
                    <div class="text-white/60 text-xs md:text-sm">{{ $label }}</div>
                    <div class="text-3xl md:text-4xl font-extrabold text-white mt-2 font-fa-num">{{ $value }}</div>
                    <div class="text-white/50 text-xs mt-1 font-fa-num">{{ $caption }}</div>
                </div>
            @endforeach
        </div>

        {{-- ============ نوبت من ============ --}}
        <div class="bg-white/10 backdrop-blur rounded-[var(--radius-card)] p-6 md:p-7 mb-8">
            <div class="flex items-start gap-3 mb-5">
                <span class="w-10 h-10 rounded-2xl bg-accent/25 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-white font-bold text-lg">نوبت من</h2>
                    <p class="text-white/60 text-sm mt-1">شماره موبایلی که با آن نوبت گرفته‌اید را وارد کنید تا جای خود در صف را ببینید.</p>
                </div>
            </div>

            <form wire:submit="trackAppointment" class="flex flex-col sm:flex-row gap-3">
                <input type="tel" inputmode="numeric" wire:model="trackMobile" placeholder="۰۹۱۲۳۴۵۶۷۸۹"
                       class="flex-1 px-5 py-3.5 rounded-[var(--radius-input)] bg-white/10 text-white placeholder-white/40
                              border border-white/20 font-fa-num
                              focus:ring-4 focus:ring-accent/30 focus:border-accent transition">
                <x-ui.button type="submit" variant="primary" loadingTarget="trackAppointment">جستجو</x-ui.button>
                @if ($trackSearched)
                    <x-ui.button type="button" wire:click="clearTrack" variant="ghost"
                                 class="!text-white/70 hover:!bg-white/10">پاک کردن</x-ui.button>
                @endif
            </form>

            @error('trackMobile')
                <p class="text-warning text-sm mt-3">{{ $message }}</p>
            @enderror

            @if ($trackSearched && ! $errors->has('trackMobile'))
                @if ($trackResult)
                    <div class="mt-5 rounded-2xl bg-white/10 ring-1 ring-white/20 p-5 animate-fade-in-up">
                        @if ($trackResult['isCurrent'])
                            <x-ui.badge :dot="true" class="!bg-teal !text-white mb-3">نوبت شما در حال ویزیت است</x-ui.badge>
                        @elseif ($trackResult['position'] === null)
                            <x-ui.badge class="!bg-white/20 !text-white mb-3">ویزیت شما انجام شده است</x-ui.badge>
                        @else
                            <x-ui.badge class="!bg-accent !text-white mb-3">شما در صف هستید</x-ui.badge>
                        @endif

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach ([
                                ['شماره‌ی شما در صف', $trackResult['position'] ?? '—'],
                                ['نفرات جلوتر', $trackResult['ahead']],
                                ['ساعت نوبت', \Illuminate\Support\Str::of($trackResult['appointment']->start_time)->substr(0, 5)],
                                ['انتظار تخمینی', $trackResult['wait'] . ' دقیقه'],
                            ] as [$label, $value])
                                <div>
                                    <div class="text-white/50 text-xs">{{ $label }}</div>
                                    <div class="text-white font-extrabold text-xl mt-1 font-fa-num">{{ $value }}</div>
                                </div>
                            @endforeach
                        </div>

                        <p class="text-white/60 text-sm mt-4">
                            پزشک: <span class="text-white font-semibold">دکتر {{ $trackResult['doctor'] }}</span>
                            — وضعیت: {{ $trackResult['appointment']->status->label() }}
                        </p>
                    </div>
                @else
                    <div class="mt-5 rounded-2xl bg-white/5 p-5 text-center">
                        <p class="text-white/70">برای این شماره، نوبت فعالی در امروز ثبت نشده است.</p>
                        <x-ui.button :href="route('doctors.index')" variant="primary" size="sm" class="mt-4">رزرو نوبت</x-ui.button>
                    </div>
                @endif
            @endif
        </div>

        {{-- ============ فیلتر پزشک ============ --}}
        @if ($doctors->count() > 1)
            <div class="flex flex-wrap items-center gap-2 mb-8">
                <button wire:click="$set('doctorFilter', null)"
                        class="px-4 py-2 rounded-full text-sm font-semibold transition-colors
                               {{ $doctorFilter === null ? 'bg-white text-navy' : 'bg-white/10 text-white/70 hover:bg-white/20' }}">
                    همه‌ی پزشکان
                </button>
                @foreach ($doctors as $d)
                    <button wire:key="doc-{{ $d['id'] }}" wire:click="$set('doctorFilter', {{ $d['id'] }})"
                            class="px-4 py-2 rounded-full text-sm font-semibold transition-colors flex items-center gap-2
                                   {{ $doctorFilter === $d['id'] ? 'bg-white text-navy' : 'bg-white/10 text-white/70 hover:bg-white/20' }}">
                        دکتر {{ $d['name'] }}
                        <span class="text-xs font-fa-num opacity-70">({{ $d['remaining'] }})</span>
                    </button>
                @endforeach
            </div>
        @endif

        {{-- ============ صف هر پزشک ============ --}}
        <div wire:loading.delay.class="opacity-50" class="space-y-6 transition-opacity">
            @forelse ($queues as $q)
                <section wire:key="queue-{{ $q['doctorId'] }}"
                         class="bg-white/5 rounded-[var(--radius-card)] p-5 md:p-6 animate-fade-in-up">

                    {{-- سربرگ پزشک --}}
                    <div class="flex items-center justify-between gap-4 flex-wrap mb-5">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center
                                         text-white font-extrabold shrink-0">
                                {{ \Illuminate\Support\Str::substr($q['doctorName'] ?? '؟', 0, 1) }}
                            </span>
                            <div class="min-w-0">
                                <h2 class="text-white font-bold truncate">دکتر {{ $q['doctorName'] }}</h2>
                                <p class="text-white/50 text-sm truncate">{{ $q['specialty'] ?? 'پزشک' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 flex-wrap">
                            @if ($q['delayMinutes'] > 10)
                                <x-ui.badge class="!bg-warning/25 !text-white font-fa-num">{{ $q['delayMinutes'] }} دقیقه تأخیر</x-ui.badge>
                            @endif
                            <x-ui.badge class="!bg-white/10 !text-white/80 font-fa-num">{{ $q['queue']->count() }} نفر در صف</x-ui.badge>
                            <x-ui.badge class="!bg-white/10 !text-white/80 font-fa-num">~{{ $q['avgDuration'] }} دقیقه ویزیت</x-ui.badge>
                        </div>
                    </div>

                    {{-- نوار پیشرفت --}}
                    <div class="mb-5">
                        <div class="flex justify-between text-xs text-white/50 mb-2 font-fa-num">
                            <span>{{ $q['completed'] }} از {{ $q['total'] }} نوبت انجام شده</span>
                            <span>{{ $q['progress'] }}٪</span>
                        </div>
                        <div class="h-2 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-teal transition-all duration-500"
                                 style="width: {{ $q['progress'] }}%"></div>
                        </div>
                    </div>

                    {{-- ردیف‌های صف --}}
                    @if ($q['queue']->isEmpty())
                        <p class="text-white/50 text-center py-8">صف این پزشک برای امروز خالی است.</p>
                    @else
                        <div class="space-y-3">
                            @foreach ($q['queue'] as $index => $a)
                                <x-ui.queue-row
                                    wire:key="apt-{{ $a->id }}"
                                    :appointment="$a"
                                    :position="$index + 1"
                                    :state="$q['current']?->is($a) ? 'current' : ($q['next']?->is($a) ? 'next' : 'queued')" />
                            @endforeach
                        </div>
                    @endif
                </section>
            @empty
                <div class="bg-white/5 rounded-[var(--radius-card)] p-16 text-center">
                    <div class="text-5xl mb-4">🌿</div>
                    <p class="text-white/70 text-lg">
                        {{ $doctorFilter ? 'برای این پزشک امروز نوبتی ثبت نشده است.' : 'در حال حاضر بیماری در صف انتظار نیست.' }}
                    </p>
                    @if ($doctorFilter)
                        <x-ui.button wire:click="$set('doctorFilter', null)" variant="ghost"
                                     class="mt-5 !text-white/80 hover:!bg-white/10">نمایش همه‌ی پزشکان</x-ui.button>
                    @else
                        <x-ui.button :href="route('doctors.index')" variant="primary" class="mt-5">رزرو نوبت</x-ui.button>
                    @endif
                </div>
            @endforelse
        </div>

        <p class="text-white/40 text-xs text-center mt-8 font-fa-num">
            این صفحه هر ۱۵ ثانیه به‌طور خودکار به‌روزرسانی می‌شود. زمان‌های انتظار تخمینی است.
        </p>
    </div>
</div>
