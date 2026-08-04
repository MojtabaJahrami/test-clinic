<?php

namespace App\Filament\Doctor\Widgets;

use App\Enums\AppointmentStatus;
use App\Filament\Concerns\ScopesToDoctor;
use App\Models\Appointment;
use App\Support\Jalali;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * نوبت‌های امروز خود پزشک، با امکان ثبت سریع یادداشت پزشکی.
 */
class DoctorTodayAppointmentsWidget extends TableWidget
{
    use ScopesToDoctor;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('نوبت‌های امروز من')
            ->query(
                static::scopeToDoctor(
                    Appointment::query()->today()
                        ->whereIn('status', AppointmentStatus::blocking())
                        ->with(['patientProfile.user'])
                        ->orderBy('start_time')
                )
            )
            ->emptyStateHeading('امروز نوبتی ندارید.')
            ->columns([
                TextColumn::make('start_time')->label('ساعت')
                    ->formatStateUsing(fn ($state) => substr((string) $state, 0, 5)),
                TextColumn::make('patientProfile.user.name')->label('بیمار')
                    ->default(fn (Appointment $record) => $record->guest_name ?? '—'),
                TextColumn::make('status')->label('وضعیت')->badge()
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->color(fn ($state) => $state?->color()),
                TextColumn::make('vital_signs_count')->label('علائم حیاتی')
                    ->counts('vitalSigns')->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'gray'),
                TextColumn::make('appointment_date')->label('تاریخ')
                    ->formatStateUsing(fn ($state) => Jalali::date($state))
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('note')
                    ->label('یادداشت')
                    ->icon('heroicon-o-pencil-square')
                    ->visible(fn (Appointment $record) => auth()->user()?->can('update', $record))
                    ->fillForm(fn (Appointment $record) => ['medical_notes' => $record->medical_notes])
                    ->schema([
                        Textarea::make('medical_notes')->label('یادداشت پزشکی')->rows(6)->required(),
                    ])
                    ->action(function (Appointment $record, array $data): void {
                        $record->update(['medical_notes' => $data['medical_notes']]);

                        Notification::make()->title('یادداشت ذخیره شد.')->success()->send();
                    }),
            ]);
    }
}
