<?php

namespace App\Filament\Admin\Resources\DoctorProfiles\RelationManagers;

use App\Filament\Forms\Components\JalaliDatePicker;
use Filament\Actions;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ScheduleOverridesRelationManager extends RelationManager
{
    protected static string $relationship = 'scheduleOverrides';

    protected static ?string $title = 'استثناها (تعطیلی/شیفت اضافه)';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            JalaliDatePicker::make('date')->label('تاریخ')->required()->allowPastDates(),
            Toggle::make('is_available')->label('شیفت اضافه است؟ (خاموش = تعطیل)')
                ->live()->default(false),
            TimePicker::make('start_time')->label('شروع')->seconds(false)
                ->visible(fn ($get) => $get('is_available')),
            TimePicker::make('end_time')->label('پایان')->seconds(false)
                ->visible(fn ($get) => $get('is_available')),
            TextInput::make('slot_duration')->label('مدت نوبت (دقیقه)')->numeric()
                ->visible(fn ($get) => $get('is_available'))->default(15),
            TextInput::make('reason')->label('علت')->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('date')->label('تاریخ')->date(),
            IconColumn::make('is_available')->label('شیفت اضافه')->boolean(),
            TextColumn::make('start_time')->label('شروع'),
            TextColumn::make('end_time')->label('پایان'),
            TextColumn::make('reason')->label('علت'),
        ])
            ->headerActions([Actions\CreateAction::make()])
            ->recordActions([Actions\EditAction::make(), Actions\DeleteAction::make()]);
    }
}
