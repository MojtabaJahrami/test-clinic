<?php

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TriageQueueWidget extends TableWidget
{
    protected static ?string $heading = 'صف تریاژ (در انتظار ثبت علائم حیاتی)';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Appointment::query()->today()
                    ->where('status', AppointmentStatus::Confirmed->value)
                    ->whereDoesntHave('vitalSigns')
                    ->orderBy('start_time')
            )
            ->columns([
                Tables\Columns\TextColumn::make('start_time')->label('ساعت'),
                Tables\Columns\TextColumn::make('patientProfile.user.name')->label('بیمار')
                    ->default(fn ($r) => $r->guest_name ?? '—'),
                Tables\Columns\TextColumn::make('doctorProfile.user.name')->label('پزشک'),
            ])
            ->recordActions([
                Tables\Actions\Action::make('record_vitals')->label('ثبت علائم')
                    ->icon('heroicon-o-heart')->color('success')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('blood_pressure')->label('فشار خون'),
                        \Filament\Forms\Components\TextInput::make('temperature')->label('دما')->numeric(),
                        \Filament\Forms\Components\TextInput::make('weight')->label('وزن')->numeric(),
                        \Filament\Forms\Components\TextInput::make('blood_sugar')->label('قند خون')->numeric(),
                        \Filament\Forms\Components\Textarea::make('notes')->label('توضیحات'),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        $record->vitalSigns()->create([...$data, 'recorded_by' => auth()->id()]);
                    }),
            ]);
    }
}
