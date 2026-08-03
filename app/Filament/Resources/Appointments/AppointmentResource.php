<?php

namespace App\Filament\Resources\Appointments;

use App\Enums\AppointmentStatus;
use App\Filament\Resources\Appointments\Pages;
use App\Filament\Resources\Appointments\RelationManagers;
use App\Filament\Forms\Components\JalaliDatePicker;
use App\Models\Appointment;
use App\Models\DoctorProfile;
use App\Rules\NoOverlappingAppointment;
use App\Services\SlotService;
use App\Support\Jalali;
use Carbon\Carbon;
use Filament\Actions;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';
    protected static string|\UnitEnum|null $navigationGroup = 'نوبت‌دهی';
    protected static ?string $modelLabel = 'نوبت';
    protected static ?string $pluralModelLabel = 'نوبت‌ها';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('اطلاعات نوبت')->columns(2)->schema([
                Select::make('doctor_profile_id')
                    ->label('پزشک')
                    ->options(fn () => DoctorProfile::active()->with('user')->get()
                        ->pluck('user.name', 'id'))
                    ->searchable()->required()->live()
                    ->afterStateUpdated(fn (Set $set) => $set('slot', null)),

                JalaliDatePicker::make('appointment_date')
                    ->label('تاریخ نوبت')->required()->live()
                    ->afterStateUpdated(fn (Set $set) => $set('slot', null)),

                Select::make('slot')
                    ->label('بازه زمانی خالی')
                    ->options(function (Get $get): array {
                        $doctorId = $get('doctor_profile_id');
                        $date     = $get('appointment_date');
                        if (! $doctorId || ! $date) {
                            return [];
                        }
                        $doctor = DoctorProfile::find($doctorId);
                        $slots  = app(SlotService::class)
                            ->getAvailableSlots($doctor, Carbon::parse($date));

                        return $slots->mapWithKeys(fn ($s) => [
                            "{$s->start}|{$s->end}|{$s->scheduleId}" => "{$s->start} تا {$s->end}",
                        ])->toArray();
                    })
                    ->required()->live()
                    ->helperText(fn (Get $get) => static::slotHint($get))
                    ->dehydrated(false)
                    ->afterStateUpdated(function (?string $state, Set $set) {
                        if (! $state) return;
                        [$start, $end, $scheduleId] = explode('|', $state);
                        $set('start_time', $start);
                        $set('end_time', $end);
                        $set('schedule_id', $scheduleId ?: null);
                    }),

                Hidden::make('start_time')->required(),
                Hidden::make('end_time')->required(),
                Hidden::make('schedule_id'),

                Select::make('status')->label('وضعیت')
                    ->options(AppointmentStatus::options())
                    ->default(AppointmentStatus::Pending->value)->required(),

                Select::make('patient_profile_id')->label('بیمار')
                    ->relationship('patientProfile', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->user?->name ?? "پرونده #{$record->id}")
                    ->searchable()->live(),

                TextInput::make('guest_name')->label('نام مهمان')
                    ->visible(fn (Get $get) => ! $get('patient_profile_id')),
                TextInput::make('guest_mobile')->label('موبایل مهمان')
                    ->tel()->visible(fn (Get $get) => ! $get('patient_profile_id')),

                TextInput::make('discount_amount')->label('تخفیف (ریال)')->numeric()->default(0),
                Textarea::make('notes')->label('یادداشت')->columnSpanFull(),
            ]),
        ]);
    }

    protected static function slotHint(Get $get): ?string
    {
        $doctorId = $get('doctor_profile_id');
        $date     = $get('appointment_date');
        if (! $doctorId || ! $date) return null;

        $doctor = DoctorProfile::find($doctorId);
        $slots  = app(SlotService::class)->getAvailableSlots($doctor, Carbon::parse($date));

        if ($slots->isNotEmpty()) return null;

        $next = app(SlotService::class)->getNextAvailableSlot($doctor, Carbon::parse($date));
        return $next
            ? 'این روز پُر است. نزدیک‌ترین روز خالی: ' . Jalali::date($next['date'])
            : 'ظرفیت خالی در ۶۰ روز آینده یافت نشد.';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('appointment_date', 'desc')
            ->columns([
                TextColumn::make('appointment_date')->label('تاریخ')
                    ->formatStateUsing(fn ($state) => Jalali::date($state))->sortable(),
                TextColumn::make('start_time')->label('ساعت'),
                TextColumn::make('doctorProfile.user.name')->label('پزشک')->searchable(),
                TextColumn::make('patient')->label('بیمار')
                    ->getStateUsing(fn ($record) => $record->patientProfile?->user?->name
                        ?? $record->guest_name ?? '—'),
                TextColumn::make('status')->label('وضعیت')->badge()
                    ->formatStateUsing(fn ($state) => $state->label())
                    ->color(fn ($state) => $state->color()),
            ])
            ->filters([
                // وضعیت — انتخاب چند مورد هم‌زمان + جست‌وجو
                SelectFilter::make('status')->label('وضعیت')
                    ->options(AppointmentStatus::options())
                    ->multiple()
                    ->searchable(),

                // پزشک — جست‌وجو، انتخاب چندتایی، بارگذاری از پیش
                SelectFilter::make('doctor_profile_id')->label('پزشک')
                    ->relationship('doctorProfile.user', 'name')
                    ->searchable()->preload()->multiple(),

                // بیمار — جست‌وجو روی نام بیمار ثبت‌شده و نام مهمان
                Filter::make('patient_search')->label('نام بیمار/مهمان')
                    ->form([
                        TextInput::make('name')->label('نام بیمار یا مهمان'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query->when(
                            filled($data['name'] ?? null),
                            fn (Builder $q) => $q->where(function (Builder $q) use ($data): void {
                                $term = '%' . trim($data['name']) . '%';
                                $q->where('guest_name', 'like', $term)
                                    ->orWhereHas('patientProfile.user', fn (Builder $uq) => $uq->where('users.name', 'like', $term));
                            })
                        );
                    })
                    ->indicateUsing(fn (array $data): ?string =>
                        filled($data['name'] ?? null) ? 'نام: ' . $data['name'] : null),

                // موبایل مهمان — جست‌وجوی متنی
                Filter::make('guest_mobile')->label('موبایل مهمان')
                    ->form([
                        TextInput::make('mobile')->label('موبایل مهمان'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        filled($data['mobile'] ?? null),
                        fn (Builder $q) => $q->where('guest_mobile', 'like', '%' . trim($data['mobile']) . '%')
                    ))
                    ->indicateUsing(fn (array $data): ?string =>
                        filled($data['mobile'] ?? null) ? 'موبایل مهمان: ' . $data['mobile'] : null),

                // یادداشت نوبت — جست‌وجوی متنی
                Filter::make('notes')->label('یادداشت')
                    ->form([
                        TextInput::make('text')->label('متن یادداشت'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        filled($data['text'] ?? null),
                        fn (Builder $q) => $q->where(function (Builder $q) use ($data): void {
                            $term = '%' . trim($data['text']) . '%';
                            $q->where('notes', 'like', $term)
                                ->orWhere('medical_notes', 'like', $term)
                                ->orWhere('cancellation_reason', 'like', $term);
                        })
                    ))
                    ->indicateUsing(fn (array $data): ?string =>
                        filled($data['text'] ?? null) ? 'یادداشت: ' . $data['text'] : null),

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
                            $indicators[] = 'از: ' . Jalali::date($data['from']);
                        }
                        if (filled($data['until'] ?? null)) {
                            $indicators[] = 'تا: ' . Jalali::date($data['until']);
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
                                'DAYOFWEEK(appointment_date) IN (' . implode(',', array_map('intval', $values)) . ')'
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
            ])
            ->filtersFormColumns(3)
            ->recordActions([
                Actions\EditAction::make(),
                static::completeAction(),
                static::cancelAction(),
                static::rescheduleAction(),
                \BokshornIt\FilamentActivityTimeline\Actions\ActivityTimelineAction::make(),
            ]);
    }

    protected static function completeAction(): Actions\Action
    {
        return Actions\Action::make('complete')->label('تکمیل ویزیت')
            ->icon('heroicon-o-check-badge')->color('success')
            ->visible(fn (Appointment $r) => $r->status === AppointmentStatus::Confirmed)
            ->schema([
                Textarea::make('medical_notes')->label('یادداشت پزشکی')->required(),
                TextInput::make('paid_amount')->label('مبلغ دریافتی (ریال)')->numeric(),
            ])
            ->action(function (Appointment $record, array $data) {
                \DB::transaction(function () use ($record, $data) {
                    $record->update([
                        'status'        => AppointmentStatus::Completed,
                        'medical_notes' => $data['medical_notes'],
                    ]);
                    if (! empty($data['paid_amount'])) {
                        $record->payments()->create([
                            'recorded_by' => auth()->id(),
                            'amount'      => $data['paid_amount'],
                            'method'      => \App\Enums\PaymentMethod::Cash->value,
                            'status'      => \App\Enums\PaymentStatus::Paid->value,
                            'paid_at'     => now(),
                        ]);
                    }
                });
                Notification::make()->title('ویزیت با موفقیت تکمیل شد.')->success()->send();
            });
    }

    protected static function cancelAction(): Actions\Action
    {
        return Actions\Action::make('cancel')->label('لغو نوبت')
            ->icon('heroicon-o-x-circle')->color('danger')
            ->visible(fn (Appointment $r) => in_array($r->status,
                [AppointmentStatus::Pending, AppointmentStatus::Confirmed]))
            ->schema([Textarea::make('cancellation_reason')->label('علت لغو')->required()])
            ->action(function (Appointment $record, array $data) {
                $record->update([
                    'status'              => AppointmentStatus::Cancelled,
                    'cancellation_reason' => $data['cancellation_reason'],
                ]);
                Notification::make()->title('نوبت لغو شد.')->success()->send();
            });
    }

    protected static function rescheduleAction(): Actions\Action
    {
        return Actions\Action::make('reschedule')->label('جابه‌جایی')
            ->icon('heroicon-o-arrow-path')->color('warning')
            ->visible(fn (Appointment $r) => in_array($r->status,
                [AppointmentStatus::Pending, AppointmentStatus::Confirmed]))
            ->schema([
                JalaliDatePicker::make('new_date')->label('تاریخ جدید')->required()->live(),
                Select::make('new_slot')->label('اسلات جدید')
                    ->options(function (Get $get, Appointment $record): array {
                        if (! $get('new_date')) return [];
                        $slots = app(SlotService::class)
                            ->getAvailableSlots($record->doctorProfile, Carbon::parse($get('new_date')));
                        return $slots->mapWithKeys(fn ($s) => ["{$s->start}|{$s->end}" => "{$s->start} تا {$s->end}"])->toArray();
                    })->required(),
            ])
            ->action(function (Appointment $record, array $data) {
                [$start, $end] = explode('|', $data['new_slot']);
                validator([], [])->after(function ($v) use ($record, $data, $start, $end) {
                    (new NoOverlappingAppointment(
                        $record->doctor_profile_id, $data['new_date'], $start, $end, $record->id
                    ))->validate('slot', null, fn ($m) => $v->errors()->add('new_slot', $m));
                })->validate();

                $record->update([
                    'appointment_date' => $data['new_date'],
                    'start_time'       => $start,
                    'end_time'         => $end,
                ]);
                Notification::make()->title('نوبت جابه‌جا شد.')->success()->send();
            });
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\PaymentsRelationManager::class,
            RelationManagers\VitalSignsRelationManager::class,
            RelationManagers\MedicalDocumentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit'   => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
