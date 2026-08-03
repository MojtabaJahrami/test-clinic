<div class="bg-soft/30 min-h-screen pb-20">
    {{-- Hero پروفایل پزشک --}}
    <div class="bg-white border-b border-border">
        <div class="max-w-6xl mx-auto px-6 py-12 md:py-16">
            <div class="flex flex-col md:flex-row gap-8 items-center md:items-start animate-fade-in-up">
                <div class="w-32 h-32 rounded-[var(--radius-card)] bg-soft shadow-ocean overflow-hidden flex items-center justify-center shrink-0">
                    @if($doctor->user->avatar_path ?? false)
                        <img src="{{ asset('storage/'.$doctor->user->avatar_path) }}" alt="دکتر {{ $doctor->user->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="text-5xl font-extrabold text-accent">{{ mb_substr($doctor->user->name, 0, 1) }}</span>
                    @endif
                </div>
                <div class="flex-1 text-center md:text-right">
                    <div class="flex flex-wrap items-center justify-center md:justify-start gap-3">
                        <h1 class="text-2xl md:text-3xl font-extrabold text-navy">دکتر {{ $doctor->user->name }}</h1>
                        <x-ui.badge variant="teal" :dot="true">پذیرش آنلاین</x-ui.badge>
                    </div>
                    <p class="text-accent font-semibold mt-2">{{ $doctor->specialty->name }}</p>
                    <div class="flex items-center justify-center md:justify-start gap-2 mt-3">
                        <x-ui.star-rating :rating="$doctor->average_rating" />
                        <span class="text-sm text-secondary font-fa-num">
                            {{ number_format((float)$doctor->average_rating, 1) }} از ۵ ({{ $doctor->reviews_count }} نظر)
                        </span>
                    </div>
                    <div class="flex flex-wrap gap-4 justify-center md:justify-start mt-6 text-sm text-secondary">
                        @if($doctor->medical_license_number)
                            <span class="flex items-center gap-1.5">🎓 نظام پزشکی: <span class="font-fa-num">{{ $doctor->medical_license_number }}</span></span>
                        @endif
                        <span class="flex items-center gap-1.5">💰 ویزیت: <span class="font-fa-num font-semibold text-navy">{{ number_format($doctor->visit_fee) }} ریال</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- محتوای اصلی --}}
        <div class="lg:col-span-2 space-y-6">
            <x-ui.card :hover="false">
                <h2 class="text-lg font-bold text-navy mb-4">درباره پزشک</h2>
                <p class="text-secondary leading-loose">
                    {{ $doctor->bio ?: 'دکتر '.$doctor->user->name.'، متخصص '.$doctor->specialty->name.' با سال‌ها تجربه در تشخیص و درمان بیماری‌ها و تعهد به ارائه‌ی بهترین خدمات درمانی به بیماران است.' }}
                </p>
            </x-ui.card>

            {{-- نظرات تأییدشده --}}
            <x-ui.card :hover="false">
                <h2 class="text-lg font-bold text-navy mb-5">نظرات بیماران</h2>
                <div class="space-y-4">
                    @forelse ($doctor->approvedReviews as $review)
                        <div class="border-b border-border pb-4 last:border-0">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-navy">{{ $review->patientProfile?->user?->name ?? 'بیمار' }}</span>
                                <x-ui.star-rating :rating="$review->rating" />
                            </div>
                            <p class="text-secondary text-sm mt-2 leading-relaxed">{{ $review->comment }}</p>
                        </div>
                    @empty
                        <p class="text-secondary text-sm text-center py-6">هنوز نظری ثبت نشده است.</p>
                    @endforelse
                </div>
            </x-ui.card>
        </div>

        {{-- کارت رزرو نوبت (چسبان) --}}
        <div class="lg:col-span-1">
            <div class="lg:sticky lg:top-24">
                <x-ui.card :hover="false" class="border-2 border-accent/20">
                    <h3 class="text-lg font-bold text-navy">رزرو نوبت</h3>
                    <p class="text-sm text-secondary mt-1">تاریخ و ساعت خالی را انتخاب کنید.</p>

                    {{-- تقویم جلالی --}}
                    <div class="mt-5" wire:ignore>
                        <x-jalali-calendar wire-model="selectedDate" />
                    </div>

                    {{-- اسلات‌ها --}}
                    <div class="mt-5">
                        <p class="text-sm font-semibold text-navy mb-3">ساعت‌های خالی</p>
                        <div wire:loading.remove wire:target="selectedDate" class="grid grid-cols-3 gap-2">
                            @forelse ($availableSlots as $slot)
                                <button wire:click="selectSlot('{{ $slot->start }}')"
                                        class="py-2.5 rounded-xl border text-sm font-semibold font-fa-num transition-all
                                               {{ ($selectedSlot ?? null) === $slot->start
                                                  ? 'bg-accent text-white border-accent'
                                                  : 'bg-white text-navy border-border hover:border-accent' }}">
                                    {{ $slot->start }}
                                </button>
                            @empty
                                <p class="col-span-3 text-sm text-secondary text-center py-4 bg-soft rounded-xl">
                                    برای این روز ظرفیت خالی نیست.
                                </p>
                            @endforelse
                        </div>
                        <div wire:loading wire:target="selectedDate" class="grid grid-cols-3 gap-2">
                            @for($i=0;$i<6;$i++)<div class="h-10 bg-soft rounded-xl animate-pulse"></div>@endfor
                        </div>
                    </div>

                    <x-ui.button wire:click="book" variant="primary" size="lg" class="w-full mt-6" loadingTarget="book">
                        تأیید و ادامه رزرو
                    </x-ui.button>
                </x-ui.card>
            </div>
        </div>
    </div>
</div>
