<div>
    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden bg-gradient-to-b from-soft to-white">
        {{-- تزئین پس‌زمینه --}}
        <div class="absolute inset-0 -z-10 opacity-60" aria-hidden="true">
            <div class="absolute top-10 -right-20 w-72 h-72 bg-accent/10 rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 -left-20 w-80 h-80 bg-teal/10 rounded-full blur-3xl"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pt-16 pb-20 md:pt-24 md:pb-28">
            <div class="max-w-3xl mx-auto text-center animate-fade-in-up">
                <x-ui.badge variant="accent" class="mb-6">
                    🩺 نوبت‌دهی هوشمند و آنلاین
                </x-ui.badge>

                <h1 class="text-3xl md:text-5xl lg:text-6xl font-extrabold text-navy leading-[1.15] tracking-tight">
                    پزشک مناسب خود را پیدا کنید<br>
                    و به‌راحتی <span class="text-accent">نوبت بگیرید</span>
                </h1>

                <p class="text-secondary text-base md:text-xl mt-6 leading-relaxed max-w-2xl mx-auto">
                    با چند کلیک ساده، از میان پزشکان متخصص کلینیک نوبت آنلاین رزرو کنید و در زمان دلخواه ویزیت شوید.
                </p>

                {{-- نوار جستجو --}}
                <div class="mt-10 bg-white rounded-[var(--radius-card)] shadow-ocean p-3 md:p-4
                            flex flex-col md:flex-row gap-3 border border-border">
                    <div class="flex-1 relative">
                        <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" wire:model="search" placeholder="جستجوی نام پزشک..."
                               @keydown.enter="$wire.searchDoctors()"
                               class="w-full pr-12 pl-4 py-3.5 rounded-[var(--radius-input)] border border-border
                                      bg-soft/50 text-navy placeholder:text-secondary
                                      focus:ring-4 focus:ring-accent/20 focus:border-accent focus:bg-white transition">
                    </div>
                    <select wire:model="specialty"
                            class="md:w-52 py-3.5 px-4 rounded-[var(--radius-input)] border border-border bg-soft/50 text-navy
                                   focus:ring-4 focus:ring-accent/20 focus:border-accent transition">
                        <option value="">همه تخصص‌ها</option>
                        @foreach ($specialties as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                    <x-ui.button wire:click="searchDoctors" variant="primary" size="lg" loadingTarget="searchDoctors">
                        جستجو
                    </x-ui.button>
                </div>

                {{-- آمار شمارنده‌دار --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-14"
                     x-data="{ shown: false }" x-intersect.once="shown = true">
                    @foreach ([
                        ['doctors', 'پزشک متخصص', '👨‍⚕️'],
                        ['patients', 'بیمار خدمت‌گرفته', '❤️'],
                        ['appointments', 'نوبت فعال', '📅'],
                        ['specialties', 'تخصص پزشکی', '🏥'],
                    ] as [$key, $label, $emoji])
                        <x-ui.card :hover="false" padding="p-5" class="text-center">
                            <div class="text-2xl mb-2">{{ $emoji }}</div>
                            <div class="text-2xl md:text-3xl font-extrabold text-navy font-fa-num"
                                 x-data="{ n: 0, target: {{ $stats[$key] ?? 0 }} }"
                                 x-effect="if(shown){ let s=Date.now(); let t=setInterval(()=>{ let p=Math.min((Date.now()-s)/900,1); n=Math.floor(p*target); if(p>=1)clearInterval(t); },30) }"
                                 x-text="n.toLocaleString('fa-IR')">۰</div>
                            <div class="text-sm text-secondary mt-1">{{ $label }}</div>
                        </x-ui.card>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ================= FEATURED DOCTORS ================= --}}
    @if($topDoctors->isNotEmpty())
    <section class="max-w-7xl mx-auto px-6 py-20">
        <x-ui.section-title
            eyebrow="پزشکان برتر"
            title="با بهترین پزشکان ما آشنا شوید"
            subtitle="تیمی از متخصصان مجرب با بالاترین امتیاز رضایت بیماران، آماده‌ی خدمت‌رسانی به شما هستند."
            :center="true" />

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($topDoctors->take(3) as $doctor)
                <x-ui.doctor-card :doctor="$doctor" />
            @endforeach
        </div>

        <div class="text-center mt-12">
            <x-ui.button :href="route('doctors.index')" variant="outline" size="lg">
                مشاهده همه پزشکان ←
            </x-ui.button>
        </div>
    </section>
    @endif

    {{-- ================= SPECIALTIES ================= --}}
    @if($specialties->isNotEmpty())
    <section class="bg-soft/50 py-20">
        <div class="max-w-7xl mx-auto px-6">
            <x-ui.section-title eyebrow="تخصص‌ها" title="خدمات تخصصی درمانی"
                subtitle="طیف گسترده‌ای از تخصص‌های پزشکی زیر یک سقف." :center="true" />

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                @php
                    $icons = ['❤️','🦷','🧴','🧠','👶','🦴'];
                @endphp
                @foreach ($specialties->take(6) as $i => $s)
                    <a href="{{ route('doctors.index', ['specialty' => $s->id]) }}" wire:navigate
                       class="group bg-white rounded-[var(--radius-card)] border border-border shadow-ocean-sm p-6
                              text-center transition-all hover:-translate-y-1 hover:shadow-ocean hover:border-accent/40">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-soft flex items-center justify-center text-2xl
                                    group-hover:bg-accent/10 transition-colors">
                            {{ $s->icon ?: $icons[$i % 6] }}
                        </div>
                        <h3 class="font-bold text-navy mt-4 text-sm">{{ $s->name }}</h3>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ================= WHY US ================= --}}
    <section class="max-w-7xl mx-auto px-6 py-20">
        <x-ui.section-title eyebrow="چرا ما؟" title="چرا کلینیک سلامت را انتخاب کنید؟" :center="true" />
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ([
                ['👨‍⚕️','پزشکان مجرب','تیمی از متخصصان با سال‌ها تجربه و بالاترین سطح دانش روز پزشکی.'],
                ['📱','نوبت‌دهی آنلاین','رزرو نوبت در هر ساعت شبانه‌روز، بدون نیاز به مراجعه حضوری.'],
                ['⚡','سیستم انتظار سریع','مدیریت هوشمند صف و نمایش زنده‌ی زمان انتظار شما.'],
                ['🔒','پرونده امن','نگهداری اطلاعات پزشکی شما با بالاترین استانداردهای امنیتی.'],
            ] as [$icon, $title, $desc])
                <x-ui.card class="text-center">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-soft flex items-center justify-center text-3xl">{{ $icon }}</div>
                    <h3 class="font-bold text-navy mt-5">{{ $title }}</h3>
                    <p class="text-sm text-secondary mt-2 leading-relaxed">{{ $desc }}</p>
                </x-ui.card>
            @endforeach
        </div>
    </section>

    {{-- ================= WAITING ROOM PREVIEW ================= --}}
    <section class="max-w-7xl mx-auto px-6 py-10">
        <x-ui.card :hover="false" class="bg-gradient-to-l from-navy to-secondary text-white overflow-hidden relative" padding="p-8 md:p-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center relative z-10">
                <div>
                    <x-ui.badge variant="navy" :dot="true" class="!bg-white/15 !text-white mb-4">وضعیت زنده</x-ui.badge>
                    <h3 class="text-2xl md:text-3xl font-extrabold">اتاق انتظار هوشمند</h3>
                    <p class="text-white/70 mt-3 leading-relaxed">
                        نوبت خود را از راه دور دنبال کنید. شماره‌ی صف و زمان تخمینی انتظار به‌صورت زنده به‌روزرسانی می‌شود.
                    </p>
                    <x-ui.button :href="route('waiting-room')" variant="primary" size="lg" class="mt-6">
                        مشاهده صف زنده
                    </x-ui.button>
                </div>
                <div class="flex gap-4">
                    <div class="flex-1 bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
                        <div class="text-4xl font-extrabold font-fa-num">{{ $stats['appointments'] ?? 0 }}</div>
                        <div class="text-sm text-white/70 mt-1">نوبت فعال امروز</div>
                    </div>
                    <div class="flex-1 bg-white/10 backdrop-blur rounded-2xl p-6 text-center">
                        <div class="text-4xl font-extrabold font-fa-num">{{ $stats['doctors'] ?? 0 }}</div>
                        <div class="text-sm text-white/70 mt-1">پزشک آماده</div>
                    </div>
                </div>
            </div>
        </x-ui.card>
    </section>

    {{-- ================= FAQ PREVIEW ================= --}}
    <section class="max-w-3xl mx-auto px-6 py-20">
        <x-ui.section-title eyebrow="سوالات متداول" title="پرسش‌های پرتکرار" :center="true" />
        <div class="space-y-3" x-data="{ open: 0 }">
            @foreach ($faqs as $i => [$q, $a])
                <div class="bg-white rounded-[var(--radius-card)] border border-border shadow-ocean-sm overflow-hidden">
                    <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                            class="w-full flex items-center justify-between p-5 text-right">
                        <span class="font-bold text-navy">{{ $q }}</span>
                        <svg class="w-5 h-5 text-accent transition-transform" :class="open === {{ $i }} && 'rotate-180'"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse x-cloak>
                        <p class="px-5 pb-5 text-secondary leading-relaxed">{{ $a }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-8">
            <x-ui.button :href="route('faq')" variant="ghost">مشاهده همه سوالات</x-ui.button>
        </div>
    </section>

    {{-- ================= DARK CTA BANNER ================= --}}
    <section class="max-w-7xl mx-auto px-6 pb-10">
        <div class="bg-navy rounded-[var(--radius-card)] shadow-ocean-lg px-8 py-14 md:py-20 text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-accent/10 rounded-full blur-3xl"></div>
            <div class="relative z-10">
                <h2 class="text-2xl md:text-4xl font-extrabold text-white">همین امروز نوبت خود را رزرو کنید</h2>
                <p class="text-white/60 mt-4 max-w-xl mx-auto">سلامتی شما اولویت ماست. در کمتر از یک دقیقه نوبت آنلاین بگیرید.</p>
                <x-ui.button :href="route('doctors.index')" variant="primary" size="lg" class="mt-8">
                    رزرو نوبت آنلاین
                </x-ui.button>
            </div>
        </div>
    </section>
</div>
