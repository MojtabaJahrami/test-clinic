<div class="bg-soft/30 min-h-screen">
    {{-- سربرگ + فیلترها --}}
    <div class="bg-white border-b border-border">
        <div class="max-w-7xl mx-auto px-6 py-12 md:py-16 animate-fade-in-up">
            <x-ui.badge variant="accent" class="mb-4">جستجوی پزشک</x-ui.badge>
            <h1 class="text-3xl md:text-4xl font-extrabold text-navy">پزشکان متخصص ما</h1>
            <p class="text-secondary mt-3 max-w-2xl">از میان پزشکان مجرب کلینیک، متخصص موردنظر خود را انتخاب و نوبت رزرو کنید.</p>

            {{-- فیلترها --}}
            <div class="mt-8 grid grid-cols-1 md:grid-cols-12 gap-3">
                <div class="md:col-span-6 relative">
                    <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-secondary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" wire:model.live.debounce.400ms="search" placeholder="جستجوی نام پزشک..."
                           class="w-full pr-12 pl-4 py-3.5 rounded-[var(--radius-input)] border border-border bg-white
                                  focus:ring-4 focus:ring-accent/20 focus:border-accent transition">
                </div>
                <select wire:model.live="specialty"
                        class="md:col-span-3 py-3.5 px-4 rounded-[var(--radius-input)] border border-border bg-white
                               focus:ring-4 focus:ring-accent/20 focus:border-accent transition">
                    <option value="">همه تخصص‌ها</option>
                    @foreach ($specialties as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach
                </select>
                <label class="md:col-span-3 flex items-center justify-center gap-2 px-4 py-3.5 rounded-[var(--radius-input)]
                              border border-border bg-white cursor-pointer hover:border-accent transition">
                    <input type="checkbox" wire:model.live="availableToday" class="rounded text-accent focus:ring-accent">
                    <span class="text-sm font-semibold text-navy">فقط دارای نوبت امروز</span>
                </label>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12">
        {{-- Skeleton هنگام بارگذاری --}}
        <div wire:loading.delay class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @for ($i = 0; $i < 6; $i++)
                <div class="bg-white rounded-[var(--radius-card)] border border-border p-7 animate-pulse">
                    <div class="w-24 h-24 rounded-full bg-soft mx-auto"></div>
                    <div class="h-4 bg-soft rounded-full mt-5 w-2/3 mx-auto"></div>
                    <div class="h-3 bg-soft rounded-full mt-3 w-1/2 mx-auto"></div>
                    <div class="h-11 bg-soft rounded-[var(--radius-btn)] mt-8"></div>
                </div>
            @endfor
        </div>

        {{-- نتایج --}}
        <div wire:loading.remove.delay>
            @if ($doctors->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($doctors as $doctor)
                        <x-ui.doctor-card :doctor="$doctor" />
                    @endforeach
                </div>
                <div class="mt-12">{{ $doctors->links() }}</div>
            @else
                {{-- Empty state --}}
                <div class="text-center py-20">
                    <div class="w-20 h-20 mx-auto rounded-full bg-soft flex items-center justify-center text-4xl">🔍</div>
                    <h3 class="text-xl font-bold text-navy mt-6">پزشکی یافت نشد</h3>
                    <p class="text-secondary mt-2">فیلترها را تغییر دهید یا عبارت دیگری جستجو کنید.</p>
                    <x-ui.button wire:click="$set('search', '')" variant="outline" class="mt-6">پاک کردن فیلترها</x-ui.button>
                </div>
            @endif
        </div>
    </div>
</div>
