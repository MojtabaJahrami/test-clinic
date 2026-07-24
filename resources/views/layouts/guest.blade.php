<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'کلینیک سلامت | نوبت‌دهی آنلاین پزشکان' }}</title>
    <meta name="description" content="رزرو آنلاین نوبت پزشکان متخصص، مشاهده صف انتظار زنده و پرونده پزشکی امن در کلینیک سلامت.">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen flex flex-col bg-surface">

    {{-- ============ NAVBAR (چسبان، scroll-aware، با blur) ============ --}}
    <header x-data="{ open: false, scrolled: false }"
            @scroll.window="scrolled = window.pageYOffset > 20"
            class="sticky top-0 z-50 transition-all duration-300"
            :class="scrolled ? 'bg-white/90 backdrop-blur-md shadow-ocean-sm' : 'bg-white/70 backdrop-blur-sm'">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="h-18 flex items-center justify-between py-3">

                {{-- لوگو --}}
                <a href="{{ route('home') }}" wire:navigate class="flex items-center gap-2.5">
                    <span class="w-10 h-10 rounded-2xl bg-navy flex items-center justify-center shadow-ocean-sm">
                        <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0V8H8a1 1 0 110-2h3V3a1 1 0 011-1z"/>
                            <path d="M4 12a8 8 0 1116 0 1 1 0 11-2 0 6 6 0 10-12 0 1 1 0 11-2 0z"/>
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold text-navy">کلینیک سلامت</span>
                </a>

                {{-- منوی دسکتاپ --}}
                <div class="hidden lg:flex items-center gap-1">
                    @foreach ([
                        ['home', 'خانه'],
                        ['doctors.index', 'پزشکان'],
                        ['waiting-room', 'اتاق انتظار'],
                        ['faq', 'سوالات متداول'],
                        ['contact', 'تماس با ما'],
                    ] as [$route, $label])
                        <a href="{{ route($route) }}" wire:navigate
                           class="px-4 py-2 rounded-full text-sm font-semibold transition-colors
                                  {{ request()->routeIs($route) ? 'text-accent bg-soft' : 'text-secondary hover:text-navy hover:bg-soft' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                {{-- CTA --}}
                <div class="hidden lg:block">
                    <x-ui.button :href="route('doctors.index')" variant="primary" size="md">
                        رزرو نوبت
                    </x-ui.button>
                </div>

                {{-- دکمه موبایل --}}
                <button @click="open = !open" class="lg:hidden p-2 rounded-xl hover:bg-soft" aria-label="منو">
                    <svg class="w-6 h-6 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!open" stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="open" stroke-linecap="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- منوی موبایل --}}
            <div x-show="open" x-collapse x-cloak class="lg:hidden pb-4 space-y-1">
                @foreach ([
                    ['home', 'خانه'], ['doctors.index', 'پزشکان'],
                    ['waiting-room', 'اتاق انتظار'], ['faq', 'سوالات متداول'], ['contact', 'تماس با ما'],
                ] as [$route, $label])
                    <a href="{{ route($route) }}" wire:navigate
                       class="block px-4 py-3 rounded-2xl text-sm font-semibold
                              {{ request()->routeIs($route) ? 'text-accent bg-soft' : 'text-secondary hover:bg-soft' }}">
                        {{ $label }}
                    </a>
                @endforeach
                <x-ui.button :href="route('doctors.index')" variant="primary" class="w-full mt-2">رزرو نوبت</x-ui.button>
            </div>
        </nav>
    </header>

    {{-- ============ MAIN ============ --}}
    <main class="flex-1">{{ $slot }}</main>

    {{-- ============ FOOTER ============ --}}
    <footer class="bg-navy text-white/70 mt-24">
        <div class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-4 gap-10">
            <div class="md:col-span-1">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="w-10 h-10 rounded-2xl bg-white/10 flex items-center justify-center">
                        <svg class="w-5 h-5 text-accent" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2a1 1 0 011 1v3h3a1 1 0 110 2h-3v3a1 1 0 11-2 0V8H8a1 1 0 110-2h3V3a1 1 0 011-1z"/>
                            <path d="M4 12a8 8 0 1116 0 1 1 0 11-2 0 6 6 0 10-12 0 1 1 0 11-2 0z"/>
                        </svg>
                    </span>
                    <span class="text-lg font-extrabold text-white">کلینیک سلامت</span>
                </div>
                <p class="text-sm leading-relaxed">
                    مرکز تخصصی درمانی با پزشکان مجرب و سیستم نوبت‌دهی آنلاین هوشمند برای آرامش خاطر شما.
                </p>
            </div>

            @foreach ([
                'دسترسی سریع' => [['home','خانه'],['doctors.index','پزشکان'],['waiting-room','اتاق انتظار']],
                'راهنما' => [['faq','سوالات متداول'],['contact','تماس با ما'],['home','قوانین']],
            ] as $group => $links)
                <div>
                    <h4 class="text-white font-bold mb-4">{{ $group }}</h4>
                    <ul class="space-y-2.5 text-sm">
                        @foreach ($links as [$route, $label])
                            <li><a href="{{ route($route) }}" wire:navigate class="hover:text-accent transition-colors">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div>
                <h4 class="text-white font-bold mb-4">تماس</h4>
                <ul class="space-y-2.5 text-sm">
                    <li class="font-fa-num">۰۲۱ - ۱۲۳۴۵۶۷۸</li>
                    <li>تهران، خیابان سلامت، پلاک ۱۰</li>
                    <li>info@clinic.ir</li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-6 py-6 text-center text-sm font-fa-num">
                © {{ \App\Support\Jalali::date(now(), 'Y') }} کلینیک سلامت — تمامی حقوق محفوظ است.
            </div>
        </div>
    </footer>

    {{-- اسکریپت‌های push‌شده توسط کامپوننت‌ها (تقویم و...) --}}
    @stack('scripts')
    @livewireScripts
</body>
</html>
