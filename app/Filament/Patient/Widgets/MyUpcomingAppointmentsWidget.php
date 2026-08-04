<?php

namespace App\Filament\Patient\Widgets;

use App\Enums\AppointmentStatus;
use App\Filament\Concerns\ScopesToPatient;
use App\Models\Appointment;
use App\Support\Jalali;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * نوبت‌های آینده‌ی بیمار با امکان لغو (در چارچوب قاعده‌ی مهلت لغو).
 */
class MyUpcomingAppointmentsWidget extends TableWidget
{
    use ScopesToPatient;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('نوبت‌های آینده من')
            ->query(
                static::scopeToPatient(
                    Appointment::query()
                        ->whereDate('appointment_date', '>=', today())
                        ->whereIn('status', AppointmentStatus::blocking())
                        ->with(['doctorProfile.user', 'doctorProfile.specialty'])
                        ->orderBy('appointment_date')
                        ->orderBy('start_time')
                )
            )
            ->emptyStateHeading('نوبت آینده‌ای ندارید.')
            ->columns([
                TextColumn::make('appointment_date')->label('تاریخ')
                    ->formatStateUsing(fn ($state) => Jalali::date($state))
                    ->description(fn (Appointment $record) => Jalali::dayName($record->appointment_date)),
                TextColumn::make('start_time')->label('ساعت')
                    ->formatStateUsing(fn ($state) => substr((string) $state, 0, 5)),
                TextColumn::make('doctorProfile.user.name')->label('پزشک'),
                TextColumn::make('doctorProfile.specialty.name')->label('تخصص')->badge()->placeholder('—'),
                TextColumn::make('status')->label('وضعیت')->badge()
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->color(fn ($state) => $state?->color()),
            ])
            ->recordActions([
                Action::make('cancel')
                    ->label('لغو نوبت')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Appointment $record) => auth()->user()?->can('cancel', $record))
                    ->schema([
                        Textarea::make('cancellation_reason')->label('علت لغو')->required()->rows(3),
                    ])
                    ->action(function (Appointment $record, array $data): void {
                        $record->update([
                            'status' => AppointmentStatus::Cancelled,
                            'cancellation_reason' => $data['cancellation_reason'],
                        ]);

                        Notification::make()->title('نوبت شما لغو شد.')->success()->send();
                    }),
            ]);
    }
}
