<?php

namespace App\Forms\Components;

use App\Support\Jalali;
use Carbon\Carbon;
use Filament\Forms\Components\TextInput;

class JalaliDatePicker extends TextInput
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->placeholder('۱۴۰۳/۰۷/۱۵')
            ->helperText('تاریخ به‌صورت شمسی نمایش داده می‌شود.')
            ->formatStateUsing(fn (?string $state) => $state ? Jalali::date(Carbon::parse($state)) : null)
            ->dehydrateStateUsing(fn (?string $state) => $state);
    }
}
