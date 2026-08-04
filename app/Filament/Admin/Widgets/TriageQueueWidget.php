<?php

namespace App\Filament\Admin\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TriageQueueWidget extends TableWidget
{
    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('صف تریاژ (در انتظار ثبت علائم حیاتی)')
            ->query(
                Appointment::query()->today()
                    ->where('status', AppointmentStatus::Confirmed->value)
                    ->whereDoesntHave('vitalSigns')
                    ->orderBy('start_time')
            )
            ->columns([
                TextColumn::make('start_time')->label('ساعت'),
                TextColumn::make('patientProfile.user.name')->label('بیمار')
                    ->default(fn ($r) => $r->guest_name ?? '—'),
                TextColumn::make('doctorProfile.user.name')->label('پزشک'),
            ])
            ->recordActions([
                Action::make('record_vitals')->label('ثبت علائم')
                    ->icon('heroicon-o-heart')->color('success')
                    ->schema([
                        TextInput::make('blood_pressure')->label('فشار خون'),
                        TextInput::make('temperature')->label('دما')->numeric(),
                        TextInput::make('weight')->label('وزن')->numeric(),
                        TextInput::make('blood_sugar')->label('قند خون')->numeric(),
                        Textarea::make('notes')->label('توضیحات'),
                    ])
                    ->action(function (Appointment $record, array $data) {
                        $record->vitalSigns()->create([...$data, 'recorded_by' => auth()->id()]);
                    }),
            ]);
    }
}
