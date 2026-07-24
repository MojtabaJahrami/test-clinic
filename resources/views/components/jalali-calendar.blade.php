@props(['wireModel' => 'selectedDate'])

{{--
  تقویم شمسی سبک با Alpine.
  - نمایش: کاملاً شمسی (ماه/روز/هفته فارسی + ارقام فارسی)
  - ذخیره: تاریخ میلادی (Y-m-d) از طریق wire:model به Livewire ارسال می‌شود.

  معماری تاریخ (مهم):
   • UI شمسی است (نمایش)
   • wire:model همیشه مقدار میلادی Y-m-d را می‌فرستد (ذخیره)
   • دیتابیس میلادی می‌ماند — app/Support/Jalali.php برای نمایش خروجی‌ها استفاده می‌شود.
--}}
<div x-data="jalaliCalendar(@js($wireModel))" x-init="init()"
     class="bg-white rounded-[var(--radius-card)] border border-border p-4 select-none">

    {{-- سربرگ ماه --}}
    <div class="flex items-center justify-between mb-4">
        <button type="button" @click="prevMonth()" class="p-2 rounded-full hover:bg-soft" aria-label="ماه قبل">
            <svg class="w-5 h-5 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>
        <span class="font-bold text-navy" x-text="monthNames[viewMonth-1] + ' ' + toFa(viewYear)"></span>
        <button type="button" @click="nextMonth()" class="p-2 rounded-full hover:bg-soft" aria-label="ماه بعد">
            <svg class="w-5 h-5 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
    </div>

    {{-- نام روزهای هفته --}}
    <div class="grid grid-cols-7 gap-1 mb-2 text-center">
        <template x-for="d in weekDays" :key="d">
            <span class="text-xs font-semibold text-secondary py-1" x-text="d"></span>
        </template>
    </div>

    {{-- روزها --}}
    <div class="grid grid-cols-7 gap-1 text-center">
        <template x-for="blank in leadingBlanks" :key="'b'+blank"><span></span></template>
        <template x-for="day in daysInMonth" :key="day">
            <button type="button" @click="selectDay(day)"
                    :disabled="isPast(day)"
                    :class="{
                        'bg-accent text-white shadow-ocean-sm': isSelected(day),
                        'text-navy hover:bg-soft': !isSelected(day) && !isPast(day),
                        'text-border cursor-not-allowed': isPast(day),
                        'ring-2 ring-teal': isToday(day) && !isSelected(day),
                    }"
                    class="aspect-square rounded-xl text-sm font-semibold font-fa-num transition-all"
                    x-text="toFa(day)"></button>
        </template>
    </div>
</div>

@once
@push('scripts')
<script>
function jalaliCalendar(wireModel) {
    return {
        wireModel,
        monthNames: ['فروردین','اردیبهشت','خرداد','تیر','مرداد','شهریور','مهر','آبان','آذر','دی','بهمن','اسفند'],
        weekDays: ['ش','ی','د','س','چ','پ','ج'],
        viewYear: 1403, viewMonth: 7,
        selected: null, // {jy, jm, jd}
        today: null,

        init() {
            const t = this.gregorianToJalali(new Date());
            this.today = t;
            this.viewYear = t.jy; this.viewMonth = t.jm;
        },

        // ------- ابزار نمایش -------
        toFa(n) { return String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]); },

        get daysInMonth() { return this.jalaliMonthLength(this.viewYear, this.viewMonth); },
        get leadingBlanks() {
            // شنبه = 0 در تقویم ایران
            const g = this.jalaliToGregorian(this.viewYear, this.viewMonth, 1);
            const dow = new Date(g.gy, g.gm - 1, g.gd).getDay(); // 0=یکشنبه
            return Array.from({length: (dow + 1) % 7}, (_, i) => i + 1);
        },

        isSelected(d) { return this.selected && this.selected.jy===this.viewYear && this.selected.jm===this.viewMonth && this.selected.jd===d; },
        isToday(d) { return this.today && this.today.jy===this.viewYear && this.today.jm===this.viewMonth && this.today.jd===d; },
        isPast(d) {
            const g = this.jalaliToGregorian(this.viewYear, this.viewMonth, d);
            const date = new Date(g.gy, g.gm-1, g.gd);
            const now = new Date(); now.setHours(0,0,0,0);
            return date < now;
        },

        prevMonth() { if(--this.viewMonth < 1){ this.viewMonth=12; this.viewYear--; } },
        nextMonth() { if(++this.viewMonth > 12){ this.viewMonth=1; this.viewYear++; } },

        selectDay(d) {
            if (this.isPast(d)) return;
            this.selected = { jy: this.viewYear, jm: this.viewMonth, jd: d };
            const g = this.jalaliToGregorian(this.viewYear, this.viewMonth, d);
            // مقدار میلادی برای ذخیره در دیتابیس
            const gregorian = `${g.gy}-${String(g.gm).padStart(2,'0')}-${String(g.gd).padStart(2,'0')}`;
            this.$wire.set(this.wireModel, gregorian);
        },

        // ------- طول ماه و کبیسه -------
        jalaliMonthLength(jy, jm) {
            if (jm <= 6) return 31;
            if (jm <= 11) return 30;
            return this.isLeapJalali(jy) ? 30 : 29;
        },
        isLeapJalali(jy) {
            // الگوریتم کبیسه‌گیری جلالی (مبتنی بر jalaali-js)
            return ((( (jy-((jy>0)?474:473))%2820 +474+38)*682) %2816) < 682;
        },

        // ------- تبدیل جلالی↔میلادی (نسخه‌ی فشرده‌ی jalaali-js) -------
        jalaliToGregorian(jy, jm, jd) {
            let gy = jy <= 979 ? 621 : 1600;
            jy -= jy <= 979 ? 0 : 979;
            let days = (365*jy) + (Math.floor(jy/33)*8) + Math.floor(((jy%33)+3)/4) + 78 + jd + ((jm<7)?(jm-1)*31:((jm-7)*30)+186);
            gy += 400*Math.floor(days/146097); days%=146097;
            if(days>36524){ gy+=100*Math.floor(--days/36524); days%=36524; if(days>=365)days++; }
            gy+=4*Math.floor(days/1461); days%=1461;
            if(days>365){ gy+=Math.floor((days-1)/365); days=(days-1)%365; }
            let gd=days+1;
            const sal_a=[0,31,((gy%4===0&&gy%100!==0)||gy%400===0)?29:28,31,30,31,30,31,31,30,31,30,31];
            let gm; for(gm=0; gm<13 && gd>sal_a[gm]; gm++) gd-=sal_a[gm];
            return { gy, gm, gd };
        },
        gregorianToJalali(date) {
            let gy=date.getFullYear(), gm=date.getMonth()+1, gd=date.getDate();
            const g_d_m=[0,31,59,90,120,151,181,212,243,273,304,334];
            let gy2=(gm>2)?(gy+1):gy;
            let days=355666 + (365*gy) + Math.floor((gy2+3)/4) - Math.floor((gy2+99)/100) + Math.floor((gy2+399)/400) + gd + g_d_m[gm-1];
            let jy=-1595 + (33*Math.floor(days/12053)); days%=12053;
            jy+=4*Math.floor(days/1461); days%=1461;
            if(days>365){ jy+=Math.floor((days-1)/365); days=(days-1)%365; }
            let jm, jd;
            if(days<186){ jm=1+Math.floor(days/31); jd=1+(days%31); }
            else { jm=7+Math.floor((days-186)/30); jd=1+((days-186)%30); }
            return { jy, jm, jd };
        },
    }
}
</script>
@endpush
@endonce
