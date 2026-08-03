<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\DatePicker;

/**
 * انتخاب‌گر تاریخ شمسی برای پنل ادمین.
 *
 * نما (UI): تقویم شمسیِ پاپ‌آپی (مثل تقویم پیش‌فرض Filament).
 * ذخیره: همیشه تاریخ میلادی Y-m-d در State و دیتابیس می‌ماند —
 *        هیچ تغییری در ساختار تاریخ دیتابیس ایجاد نمی‌کند.
 *
 * به‌جای بازنویسیِ view جاسازی‌شده‌ی DateTimePicker، این فیلد view اختصاصی
 * خود را می‌سازد و از همان helpers تبدیل جلالی (jalaali) استفاده می‌کند که
 * تقویم فرانت‌اند (x-jalali-calendar) از آن‌ها بهره می‌برد.
 */
class JalaliDatePicker extends DatePicker
{
    protected string $view = 'filament.forms.components.jalali-date-picker';

    /**
     * آیا روزهای گذشته غیرفعال باشند؟
     * پیش‌فرض: بله (مناسب نوبت‌دهی).
     * برای فیلدهایی مثل تاریخ تولد ->allowPastDates() را صدا بزنید.
     */
    protected bool $disablePastDates = true;

    public function allowPastDates(bool $condition = true): static
    {
        $this->disablePastDates = ! $condition;

        return $this;
    }

    public function disablesPastDates(): bool
    {
        return $this->disablePastDates;
    }

    protected function setUp(): void
    {
        parent::setUp();

        // نمایش میلادی را به شکل شمسی (Y/m/d) نشان می‌دهیم؛ ولی State
        // همچنان میلادی Y-m-d باقی می‌ماند (در view مدیریت می‌شود).
        $this->displayFormat('Y/m/d');
    }
}
