<?php

namespace App\Filament\Concerns;

use App\Enums\AppointmentStatus;
use App\Filament\Forms\Components\JalaliDatePicker;
use App\Support\Jalali;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

/**
 * ستون‌ها و فیلترهای مشترک جدول نوبت‌ها.
 *
 * پنل پزشک و بیمار ستون/فیلتر «پزشک» را لازم ندارند (چون همه‌ی سطرها متعلق
 * به یک پزشک یا یک بیمار است)، بنابراین با پارامتر قابل حذف شده‌اند.
 */
trait AppointmentTable
{
    /**
     * @return array<int, mixed>
     */
    protected static function appointmentColumns(bool $withDoctor = true, bool $withPatient = true): array
    {
        return array_values(array_filter([
            TextColumn::make('appointment_date')->label('تاریخ')
                ->formatStateUsing(fn ($state) => Jalali::date($state))->sortable(),

            TextColumn::make('start_time')->label('ساعت'),

            $withDoctor
                ? TextColumn::make('doctorProfile.user.name')->label('پزشک')->searchable()
                : null,

            $withPatient
                ? TextColumn::make('patient')->label('بیمار')
                    ->getStateUsing(fn ($record) => $record->patientProfile?->user?->name
                        ?? $record->guest_name ?? '—')
                : null,

            TextColumn::make('status')->label('وضعیت')->badge()
                ->formatStateUsing(fn ($state) => $state->label())
                ->color(fn ($state) => $state->color()),
        ]));
    }

    /**
     * @return array<int, mixed>
     */
    protected static function appointmentFilters(bool $withDoctor = true, bool $withPatient = true): array
    {
        return array_values(array_filter([
            // وضعیت — انتخاب چند مورد هم‌زمان + جست‌وجو
            SelectFilter::make('status')->label('وضعیت')
                ->options(AppointmentStatus::options())
                ->multiple()
                ->searchable(),

            // پزشک — جست‌وجو، انتخاب چندتایی، بارگذاری از پیش
            $withDoctor
                ? SelectFilter::make('doctor_profile_id')->label('پزشک')
                    ->relationship('doctorProfile.user', 'name')
                    ->searchable()->preload()->multiple()
                : null,

            // بیمار — جست‌وجو روی نام بیمار ثبت‌شده و نام مهمان
            $withPatient
                ? Filter::make('patient_search')->label('نام بیمار/مهمان')
                    ->form([
                        TextInput::make('name')->label('نام بیمار یا مهمان'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            filled($data['name'] ?? null),
                            fn (Builder $q) => $q->where(function (Builder $q) use ($data): void {
                                $term = '%'.trim($data['name']).'%';
                                $q->where('guest_name', 'like', $term)
                                    ->orWhereHas('patientProfile.user', fn (Builder $uq) => $uq->where('users.name', 'like', $term));
                            })
                        );
                    })
                    ->indicateUsing(fn (array $data): ?string => filled($data['name'] ?? null) ? 'نام: '.$data['name'] : null)
                : null,

            // موبایل مهمان — جست‌وجوی متنی
            $withPatient
                ? Filter::make('guest_mobile')->label('موبایل مهمان')
                    ->form([
                        TextInput::make('mobile')->label('موبایل مهمان'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        filled($data['mobile'] ?? null),
                        fn (Builder $q) => $q->where('guest_mobile', 'like', '%'.trim($data['mobile']).'%')
                    ))
                    ->indicateUsing(fn (array $data): ?string => filled($data['mobile'] ?? null) ? 'موبایل مهمان: '.$data['mobile'] : null)
                : null,

            // یادداشت نوبت — جست‌وجوی متنی
            Filter::make('notes')->label('یادداشت')
                ->form([
                    TextInput::make('text')->label('متن یادداشت'),
                ])
                ->query(fn (Builder $query, array $data): Builder => $query->when(
                    filled($data['text'] ?? null),
                    fn (Builder $q) => $q->where(function (Builder $q) use ($data): void {
                        $term = '%'.trim($data['text']).'%';
                        $q->where('notes', 'like', $term)
                            ->orWhere('medical_notes', 'like', $term)
                            ->orWhere('cancellation_reason', 'like', $term);
                    })
                ))
                ->indicateUsing(fn (array $data): ?string => filled($data['text'] ?? null) ? 'یادداشت: '.$data['text'] : null),

            // بازه‌ی تاریخ نوبت
            Filter::make('appointment_date')->label('بازه‌ی تاریخ')
                ->form([
                    JalaliDatePicker::make('from')->label('از تاریخ')->allowPastDates(),
                    JalaliDatePicker::make('until')->label('تا تاریخ')->allowPastDates(),
                ])
                ->columns(2)
                ->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['from'] ?? null,
                            fn (Builder $q, $date) => $q->whereDate('appointment_date', '>=', $date))
                        ->when($data['until'] ?? null,
                            fn (Builder $q, $date) => $q->whereDate('appointment_date', '<=', $date));
                })
                ->indicateUsing(function (array $data): array {
                    $indicators = [];
                    if (filled($data['from'] ?? null)) {
                        $indicators[] = 'از: '.Jalali::date($data['from']);
                    }
                    if (filled($data['until'] ?? null)) {
                        $indicators[] = 'تا: '.Jalali::date($data['until']);
                    }

                    return $indicators;
                }),

            // روز هفته
            SelectFilter::make('weekday')->label('روز هفته')
                ->options([
                    '1' => 'یک‌شنبه',
                    '2' => 'دوشنبه',
                    '3' => 'سه‌شنبه',
                    '4' => 'چهارشنبه',
                    '5' => 'پنج‌شنبه',
                    '6' => 'جمعه',
                    '7' => 'شنبه',
                ])
                ->multiple()
                ->query(function (Builder $query, array $data): Builder {
                    $values = $data['values'] ?? [];

                    return $query->when(
                        count($values),
                        fn (Builder $q) => $q->whereRaw(
                            'DAYOFWEEK(appointment_date) IN ('.implode(',', array_map('intval', $values)).')'
                        )
                    );
                }),

            // نوبت‌های امروز
            Filter::make('today')->label('فقط نوبت‌های امروز')
                ->query(fn (Builder $query): Builder => $query->whereDate('appointment_date', today()))
                ->toggle(),

            // نوبت‌های آینده
            Filter::make('upcoming')->label('فقط نوبت‌های آینده')
                ->query(fn (Builder $query): Builder => $query->whereDate('appointment_date', '>=', today()))
                ->toggle(),
        ]));
    }
}
