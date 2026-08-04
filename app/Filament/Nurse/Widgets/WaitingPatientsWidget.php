<?php

namespace App\Filament\Nurse\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

/**
 * صف انتظار تریاژ: نوبت‌های تأییدشده‌ی امروز که هنوز علائم حیاتی ندارند.
 * ثبت علائم مستقیماً از همین ویجت انجام می‌شود.
 */
class WaitingPatientsWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('صف انتظار تریاژ (امروز)')
            ->query(
                Appointment::query()->today()
                    ->where('status', AppointmentStatus::Confirmed->value)
                    ->whereDoesntHave('vitalSigns')
                    ->with(['patientProfile.user', 'doctorProfile.user'])
                    ->orderBy('start_time')
            )
            ->emptyStateHeading('صف تریاژ خالی است.')
            ->columns([
                TextColumn::make('start_time')->label('ساعت')
                    ->formatStateUsing(fn ($state) => substr((string) $state, 0, 5)),
                TextColumn::make('patientProfile.user.name')->label('بیمار')
                    ->default(fn (Appointment $record) => $record->guest_name ?? '—'),
                TextColumn::make('doctorProfile.user.name')->label('پزشک'),
            ])
            ->recordActions([
                Action::make('record_vitals')
                    ->label('ثبت علائم')
                    ->icon('heroicon-o-heart')
                    ->color('success')
                    ->schema([
                        TextInput::make('blood_pressure')->label('فشار خون')->placeholder('120/80'),
                        TextInput::make('temperature')->label('دما')->numeric()->step(0.1),
                        TextInput::make('weight')->label('وزن')->numeric()->step(0.01),
                        TextInput::make('blood_sugar')->label('قند خون')->numeric(),
                        Textarea::make('notes')->label('توضیحات')->rows(2),
                    ])
                    ->action(function (Appointment $record, array $data): void {
                        $record->vitalSigns()->create([...$data, 'recorded_by' => auth()->id()]);

                        Notification::make()->title('علائم حیاتی ثبت شد.')->success()->send();
                    }),
            ]);
    }
}
