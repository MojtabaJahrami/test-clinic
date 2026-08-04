<?php

namespace App\Filament\Secretary\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Support\Jalali;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * نوبت‌های در انتظار تأیید — منشی از همین‌جا آن‌ها را تأیید می‌کند.
 */
class PendingAppointmentsWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('نوبت‌های در انتظار تأیید')
            ->query(
                Appointment::query()
                    ->where('status', AppointmentStatus::Pending->value)
                    ->whereDate('appointment_date', '>=', today())
                    ->with(['doctorProfile.user', 'patientProfile.user'])
                    ->orderBy('appointment_date')
                    ->orderBy('start_time')
            )
            ->emptyStateHeading('نوبت در انتظار تأییدی وجود ندارد.')
            ->columns([
                TextColumn::make('appointment_date')->label('تاریخ')
                    ->formatStateUsing(fn ($state) => Jalali::date($state)),
                TextColumn::make('start_time')->label('ساعت')
                    ->formatStateUsing(fn ($state) => substr((string) $state, 0, 5)),
                TextColumn::make('patientProfile.user.name')->label('بیمار')
                    ->default(fn (Appointment $record) => $record->guest_name ?? '—'),
                TextColumn::make('doctorProfile.user.name')->label('پزشک'),
            ])
            ->recordActions([
                Action::make('confirm')
                    ->label('تأیید')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Appointment $record) => auth()->user()?->can('update', $record))
                    ->action(function (Appointment $record): void {
                        $record->update(['status' => AppointmentStatus::Confirmed]);

                        Notification::make()->title('نوبت تأیید شد.')->success()->send();
                    }),
            ]);
    }
}
