/*
 * تقویم شمسی برای فیلد JalaliDatePicker در پنل ادمین Filament.
 *
 * توابع تبدیل جلالی↔میلادی (نسخه‌ی فشرده‌ی jalaali-js) — همان منطق مورد استفاده‌ی
 * تقویم فرانت‌اند (x-jalali-calendar) تا نتایج یکسان بمانند.
 * State فرم همیشه میلادی Y-m-d باقی می‌ماند؛ فقط نما (UI) شمسی است.
 */

window.jalaliMonthLength = function (jy, jm) {
    if (jm <= 6) return 31;
    if (jm <= 11) return 30;
    return window.isLeapJalali(jy) ? 30 : 29;
};

window.isLeapJalali = function (jy) {
    return ((((jy - (jy > 0 ? 474 : 473)) % 2820 + 474 + 38) * 682) % 2816) < 682;
};

window.jalaliToGregorian = function (jy, jm, jd) {
    let gy = jy <= 979 ? 621 : 1600;
    jy -= jy <= 979 ? 0 : 979;
    let days = (365 * jy) + (Math.floor(jy / 33) * 8) + Math.floor(((jy % 33) + 3) / 4) + 78 + jd + ((jm < 7) ? (jm - 1) * 31 : ((jm - 7) * 30) + 186);
    gy += 400 * Math.floor(days / 146097); days %= 146097;
    if (days > 36524) { gy += 100 * Math.floor(--days / 36524); days %= 36524; if (days >= 365) days++; }
    gy += 4 * Math.floor(days / 1461); days %= 1461;
    if (days > 365) { gy += Math.floor((days - 1) / 365); days = (days - 1) % 365; }
    let gd = days + 1;
    const sal_a = [0, 31, ((gy % 4 === 0 && gy % 100 !== 0) || gy % 400 === 0) ? 29 : 28, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    let gm; for (gm = 0; gm < 13 && gd > sal_a[gm]; gm++) gd -= sal_a[gm];
    return { gy, gm, gd };
};

window.gregorianToJalali = function (date) {
    let gy = date.getFullYear(), gm = date.getMonth() + 1, gd = date.getDate();
    const g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    let gy2 = (gm > 2) ? (gy + 1) : gy;
    let days = 355666 + (365 * gy) + Math.floor((gy2 + 3) / 4) - Math.floor((gy2 + 99) / 100) + Math.floor((gy2 + 399) / 400) + gd + g_d_m[gm - 1];
    let jy = -1595 + (33 * Math.floor(days / 12053)); days %= 12053;
    jy += 4 * Math.floor(days / 1461); days %= 1461;
    if (days > 365) { jy += Math.floor((days - 1) / 365); days = (days - 1) % 365; }
    let jm, jd;
    if (days < 186) { jm = 1 + Math.floor(days / 31); jd = 1 + (days % 31); }
    else { jm = 7 + Math.floor((days - 186) / 30); jd = 1 + ((days - 186) % 30); }
    return { jy, jm, jd };
};

window.jalaliToFaDigits = function (n) {
    return String(n).replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
};

window.jalaliPad2 = function (n) { return String(n).padStart(2, '0'); };

/**
 * کامپوننت Alpine برای فیلد انتخاب‌گر تاریخ شمسی (پاپ‌آپ).
 * gregorian (ورودی/خروجی): Y-m-d میلادی که به State فرم وصل است.
 */
window.jalaliDatePickerFormComponent = function ({ statePath, gregorian, disabled, disablePastDates }) {
    return {
        statePath,
        gregorian: gregorian || '',
        disabled: !!disabled,
        disablePastDates: disablePastDates !== false, // پیش‌فرض: غیرفعال‌سازی روزهای گذشته
        open: false,

        monthNames: ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'],
        weekDays: ['ش', 'ی', 'د', 'س', 'چ', 'پ', 'ج'],
        viewYear: 1403,
        viewMonth: 1,
        selected: null, // {jy, jm, jd}
        today: null,

        init() {
            const t = window.gregorianToJalali(new Date());
            this.today = t;

            if (this.gregorian) {
                const [gy, gm, gd] = this.gregorian.split('-').map(Number);
                const j = window.gregorianToJalali(new Date(gy, gm - 1, gd));
                this.selected = j;
                this.viewYear = j.jy;
                this.viewMonth = j.jm;
            } else {
                this.viewYear = t.jy;
                this.viewMonth = t.jm;
            }
        },

        get displayJalali() {
            if (!this.selected) return '';
            return `${window.jalaliToFaDigits(this.selected.jy)}/${window.jalaliToFaDigits(window.jalaliPad2(this.selected.jm))}/${window.jalaliToFaDigits(window.jalaliPad2(this.selected.jd))}`;
        },

        get daysInMonth() { return window.jalaliMonthLength(this.viewYear, this.viewMonth); },

        get leadingBlanks() {
            const g = window.jalaliToGregorian(this.viewYear, this.viewMonth, 1);
            const dow = new Date(g.gy, g.gm - 1, g.gd).getDay(); // 0=یکشنبه
            return Array.from({ length: (dow + 1) % 7 }, (_, i) => i + 1);
        },

        toFa(n) { return window.jalaliToFaDigits(n); },

        isSelected(d) {
            return this.selected
                && this.selected.jy === this.viewYear
                && this.selected.jm === this.viewMonth
                && this.selected.jd === d;
        },

        isToday(d) {
            return this.today
                && this.today.jy === this.viewYear
                && this.today.jm === this.viewMonth
                && this.today.jd === d;
        },

        isDisabled(d) {
            if (this.disabled) return true;
            if (!this.disablePastDates) return false;
            const g = window.jalaliToGregorian(this.viewYear, this.viewMonth, d);
            const date = new Date(g.gy, g.gm - 1, g.gd);
            const now = new Date(); now.setHours(0, 0, 0, 0);
            return date < now;
        },

        prevMonth() { if (--this.viewMonth < 1) { this.viewMonth = 12; this.viewYear--; } },
        nextMonth() { if (++this.viewMonth > 12) { this.viewMonth = 1; this.viewYear++; } },

        selectDay(d) {
            if (this.isDisabled(d)) return;
            this.selected = { jy: this.viewYear, jm: this.viewMonth, jd: d };
            const g = window.jalaliToGregorian(this.viewYear, this.viewMonth, d);
            this.gregorian = `${g.gy}-${window.jalaliPad2(g.gm)}-${window.jalaliPad2(g.gd)}`;
            // به‌روزرسانی State فرم از طریق Livewire (رعایتِ live/debounce)
            if (this.$wire && this.statePath) {
                this.$wire.set(this.statePath, this.gregorian);
            }
            this.open = false;
        },
    };
};
