@php
    use Illuminate\Support\Carbon;

    $statePath = $getStatePath();
    $state = $getState();
    $isDisabled = $isDisabled();
    $extraAlpineAttributes = $getExtraAlpineAttributes();
    $extraInputAttributeBag = $getExtraInputAttributeBag();
    $extraAttributeBag = $getExtraAttributeBag();
    $disablePastDates = $disablesPastDates();

    // state ممکن است رشته‌ی «2026-07-30» یا در فرم‌های تو در تو آرایه باشد — همیشه به Y-m-d نرمال می‌کنیم
    $raw = is_array($state) ? (collect($state)->first(fn ($v) => is_string($v) && $v !== '') ?? '') : $state;
    $gregorian = '';
    if (is_string($raw) && $raw !== '') {
        try {
            $gregorian = Carbon::parse($raw)->format('Y-m-d');
        } catch (\Throwable) {
            $gregorian = $raw;
        }
    }

    $displayText = $gregorian
        ? \App\Support\Jalali::date(Carbon::parse($gregorian))
        : __('تاریخ را انتخاب کنید');
    $placeholderText = __('تاریخ را انتخاب کنید');
@endphp

<div
    {{ $extraAttributeBag->merge($extraAlpineAttributes, escape: false)->class(['fi-fo-date-time-picker', 'relative'])->toHtml() }}
    x-data="jalaliDatePickerFormComponent({
                statePath: @js($statePath),
                gregorian: @js($gregorian),
                disabled: @js($isDisabled),
                disablePastDates: @js($disablePastDates),
            })"
    x-on:keydown.escape.prevent="open = false"
    wire:ignore
>
    {{-- ورودی مخفی حامل مقدار میلادی — به State فرم وصل است --}}
    <input
        type="hidden"
        {{ $applyStateBindingModifiers('wire:model') }}="{{ $statePath }}"
        :value="gregorian"
        {{ $extraInputAttributeBag->toHtml() }}
    />

    {{-- نمایش شمسی به‌عنوان ورودی قابل‌ کلیک --}}
    <button
        type="button"
        @click="open = !open"
        {{ $isDisabled ? 'disabled' : '' }}
        class="fi-input w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-lg border border-gray-300 text-sm bg-white {{ $isDisabled ? 'opacity-60 cursor-not-allowed' : 'hover:border-gray-400' }}"
        aria-haspopup="dialog"
        :aria-expanded="open"
    >
        <span
            class="font-fa-num {{ $gregorian ? 'text-gray-900' : 'text-gray-400' }}"
            x-text="gregorian ? displayJalali : @js($placeholderText)"
        >{{ $displayText }}</span>
        <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
        </svg>
    </button>

    {{-- تقویم پاپ‌آپ شمسی — دقیقاً زیر خود فیلد و هم‌تراز با لبه‌ی آن (راست/چپ) --}}
    <div
        x-show="open"
        x-cloak
        x-transition.origin.top
        @click.outside="open = false"
        class="absolute z-50 mt-2 w-full min-w-72 bg-white rounded-xl border border-gray-200 shadow-xl p-4 select-none start-0 top-full"
    >
        {{-- سربرگ ماه --}}
        <div class="flex items-center justify-between mb-3">
            <button type="button" @click="prevMonth()" class="p-1.5 rounded-lg hover:bg-gray-100" aria-label="{{ __('ماه قبل') }}">
                <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
            <span class="font-bold text-sm text-gray-800" x-text="monthNames[viewMonth-1] + ' ' + toFa(viewYear)"></span>
            <button type="button" @click="nextMonth()" class="p-1.5 rounded-lg hover:bg-gray-100" aria-label="{{ __('ماه بعد') }}">
                <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
        </div>

        {{-- نام روزهای هفته --}}
        <div class="grid grid-cols-7 gap-1 mb-1 text-center">
            <template x-for="d in weekDays" :key="d">
                <span class="text-[11px] font-semibold text-gray-400 py-1" x-text="d"></span>
            </template>
        </div>

        {{-- روزها --}}
        <div class="grid grid-cols-7 gap-1 text-center">
            <template x-for="blank in leadingBlanks" :key="'b'+blank"><span></span></template>
            <template x-for="day in daysInMonth" :key="day">
                <button
                    type="button"
                    @click="selectDay(day)"
                    :disabled="isDisabled(day)"
                    :class="{
                        'bg-primary-600 text-white shadow-sm': isSelected(day),
                        'text-gray-700 hover:bg-gray-100': !isSelected(day) && !isDisabled(day),
                        'text-gray-300 cursor-not-allowed': isDisabled(day),
                        'ring-2 ring-primary-200': isToday(day) && !isSelected(day),
                    }"
                    class="aspect-square rounded-lg text-sm font-semibold font-fa-num transition-all"
                    x-text="toFa(day)"></button>
            </template>
        </div>
    </div>
</div>
