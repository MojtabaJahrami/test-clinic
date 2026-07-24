<div class="bg-soft/30 min-h-screen">
    <div class="bg-white border-b border-border">
        <div class="max-w-6xl mx-auto px-6 py-16 text-center animate-fade-in-up">
            <x-ui.badge variant="accent" class="mb-4">در ارتباط باشید</x-ui.badge>
            <h1 class="text-3xl md:text-4xl font-extrabold text-navy">تماس با ما</h1>
            <p class="text-secondary mt-3">سوال یا درخواستی دارید؟ تیم پشتیبانی ما آماده‌ی پاسخگویی است.</p>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- فرم --}}
        <div class="lg:col-span-2">
            <x-ui.card :hover="false">
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-2xl bg-teal/10 text-teal flex items-center gap-3 animate-pop-in">
                        <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span class="font-semibold">{{ session('success') }}</span>
                    </div>
                @endif

                <form wire:submit="submit" class="space-y-5">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-navy mb-2">نام و نام خانوادگی</label>
                            <input type="text" wire:model="name"
                                   class="w-full px-4 py-3.5 rounded-[var(--radius-input)] border border-border bg-white
                                          focus:ring-4 focus:ring-accent/20 focus:border-accent transition"
                                   placeholder="نام شما">
                            @error('name') <p class="text-error text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-navy mb-2">شماره تماس</label>
                            <input type="tel" wire:model="mobile" dir="ltr"
                                   class="w-full px-4 py-3.5 rounded-[var(--radius-input)] border border-border bg-white text-right
                                          focus:ring-4 focus:ring-accent/20 focus:border-accent transition"
                                   placeholder="09xxxxxxxxx">
                            @error('mobile') <p class="text-error text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-navy mb-2">ایمیل</label>
                            <input type="email" wire:model="email" dir="ltr"
                                   class="w-full px-4 py-3.5 rounded-[var(--radius-input)] border border-border bg-white text-right
                                          focus:ring-4 focus:ring-accent/20 focus:border-accent transition"
                                   placeholder="email@example.com">
                            @error('email') <p class="text-error text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-navy mb-2">موضوع</label>
                            <input type="text" wire:model="subject"
                                   class="w-full px-4 py-3.5 rounded-[var(--radius-input)] border border-border bg-white
                                          focus:ring-4 focus:ring-accent/20 focus:border-accent transition"
                                   placeholder="موضوع پیام">
                            @error('subject') <p class="text-error text-xs mt-1.5">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-navy mb-2">پیام شما</label>
                        <textarea wire:model="message" rows="5"
                                  class="w-full px-4 py-3.5 rounded-3xl border border-border bg-white resize-none
                                         focus:ring-4 focus:ring-accent/20 focus:border-accent transition"
                                  placeholder="پیام خود را بنویسید..."></textarea>
                        @error('message') <p class="text-error text-xs mt-1.5">{{ $message }}</p> @enderror
                    </div>
                    <x-ui.button type="submit" variant="primary" size="lg" loadingTarget="submit">
                        ارسال پیام
                    </x-ui.button>
                </form>
            </x-ui.card>
        </div>

        {{-- اطلاعات کلینیک --}}
        <div class="space-y-4">
            @foreach ([
                ['📍','آدرس','تهران، خیابان سلامت، خیابان درمان، پلاک ۱۰'],
                ['📞','تلفن','۰۲۱ - ۱۲۳۴۵۶۷۸'],
                ['✉️','ایمیل','info@clinic.ir'],
            ] as [$icon, $title, $value])
                <x-ui.card padding="p-5" class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-soft flex items-center justify-center text-xl shrink-0">{{ $icon }}</div>
                    <div>
                        <p class="text-sm text-secondary">{{ $title }}</p>
                        <p class="font-bold text-navy mt-0.5 font-fa-num">{{ $value }}</p>
                    </div>
                </x-ui.card>
            @endforeach

            {{-- ساعات کاری --}}
            <x-ui.card :hover="false" padding="p-5">
                <h4 class="font-bold text-navy mb-3 flex items-center gap-2">🕐 ساعات کاری</h4>
                <ul class="space-y-2 text-sm">
                    <li class="flex justify-between"><span class="text-secondary">شنبه تا چهارشنبه</span><span class="font-semibold text-navy font-fa-num">۸:۰۰ - ۲۰:۰۰</span></li>
                    <li class="flex justify-between"><span class="text-secondary">پنجشنبه</span><span class="font-semibold text-navy font-fa-num">۸:۰۰ - ۱۴:۰۰</span></li>
                    <li class="flex justify-between"><span class="text-secondary">جمعه</span><span class="font-semibold text-error">تعطیل</span></li>
                </ul>
            </x-ui.card>

            {{-- نقشه (placeholder) --}}
            <div class="rounded-[var(--radius-card)] overflow-hidden border border-border shadow-ocean-sm h-48
                        bg-gradient-to-br from-soft to-white flex items-center justify-center">
                <span class="text-secondary text-sm">🗺️ نقشه موقعیت کلینیک</span>
            </div>
        </div>
    </div>
</div>
