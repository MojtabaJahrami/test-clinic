<div class="bg-soft/30 min-h-screen">
    <div class="bg-white border-b border-border">
        <div class="max-w-3xl mx-auto px-6 py-16 text-center animate-fade-in-up">
            <x-ui.badge variant="accent" class="mb-4">راهنمای شما</x-ui.badge>
            <h1 class="text-3xl md:text-4xl font-extrabold text-navy">سوالات متداول</h1>
            <p class="text-secondary mt-3">پاسخ پرتکرارترین پرسش‌های بیماران عزیز را اینجا بیابید.</p>
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-6 py-12"
         x-data="{ open: null, category: 'همه' }">

        {{-- تب دسته‌ها --}}
        <div class="flex flex-wrap gap-2 justify-center mb-10">
            @foreach (['همه','نوبت‌دهی','پرداخت','پزشکان','اتاق انتظار','پرونده پزشکی'] as $cat)
                <button @click="category = '{{ $cat }}'"
                        class="px-5 py-2.5 rounded-full text-sm font-semibold transition-all"
                        :class="category === '{{ $cat }}' ? 'bg-accent text-white shadow-ocean-sm' : 'bg-white text-secondary border border-border hover:border-accent'">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        {{-- آکاردئون --}}
        <div class="space-y-3">
            @php
                $faqs = [
                    ['نوبت‌دهی', 'چگونه نوبت آنلاین رزرو کنم؟', 'پس از انتخاب پزشک، از تقویم شمسی روز موردنظر را انتخاب کرده و از میان ساعت‌های خالی، زمان دلخواه را رزرو کنید.'],
                    ['نوبت‌دهی', 'آیا می‌توانم نوبتم را لغو کنم؟', 'بله. تا ۲۴ ساعت پیش از زمان نوبت می‌توانید از پنل کاربری خود نوبت را لغو یا به زمان دیگری منتقل کنید.'],
                    ['پرداخت', 'پرداخت آنلاین چگونه انجام می‌شود؟', 'پرداخت از طریق درگاه‌های امن بانکی انجام می‌شود و پس از پرداخت موفق، نوبت شما به‌صورت خودکار تأیید می‌گردد.'],
                    ['پرداخت', 'آیا امکان بازگشت وجه وجود دارد؟', 'در صورت لغو به‌موقع نوبت، مبلغ پرداختی طبق قوانین کلینیک به حساب شما بازگردانده می‌شود.'],
                    ['پزشکان', 'چگونه پزشک مناسب را پیدا کنم؟', 'در صفحه‌ی پزشکان می‌توانید بر اساس تخصص، نام و امتیاز بیماران، پزشک مناسب خود را جستجو و انتخاب کنید.'],
                    ['اتاق انتظار', 'اتاق انتظار زنده چیست؟', 'صفحه‌ای که وضعیت صف امروز، شماره‌ی نوبت در حال ویزیت و زمان تخمینی انتظار شما را به‌صورت زنده نمایش می‌دهد.'],
                    ['پرونده پزشکی', 'آیا اطلاعات من محرمانه است؟', 'بله. تمام اطلاعات و مدارک پزشکی شما با بالاترین استانداردهای امنیتی رمزنگاری و محافظت می‌شود.'],
                ];
            @endphp
            @foreach ($faqs as $i => [$cat, $q, $a])
                <div x-show="category === 'همه' || category === '{{ $cat }}'" x-transition
                     class="bg-white rounded-[var(--radius-card)] border border-border shadow-ocean-sm overflow-hidden">
                    <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                            class="w-full flex items-center justify-between p-5 text-right group">
                        <span class="flex items-center gap-3">
                            <x-ui.badge variant="soft" class="shrink-0">{{ $cat }}</x-ui.badge>
                            <span class="font-bold text-navy">{{ $q }}</span>
                        </span>
                        <svg class="w-5 h-5 text-accent transition-transform shrink-0" :class="open === {{ $i }} && 'rotate-180'"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open === {{ $i }}" x-collapse x-cloak>
                        <p class="px-5 pb-5 text-secondary leading-loose">{{ $a }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
