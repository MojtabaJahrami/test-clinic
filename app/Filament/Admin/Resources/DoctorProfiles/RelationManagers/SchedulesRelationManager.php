<?php

namespace App\Filament\Admin\Resources\DoctorProfiles\RelationManagers;

use App\Models\Schedule;
use Filament\Actions;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SchedulesRelationManager extends RelationManager
{
    protected static string $relationship = 'schedules';

    protected static ?string $title = 'برنامه هفتگی';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('day_of_week')->label('روز هفته')
                ->options(Schedule::DAYS)->required(),
            TimePicker::make('start_time')->label('شروع')->seconds(false)->required(),
            TimePicker::make('end_time')->label('پایان')->seconds(false)->required()
                ->after('start_time'),
            TextInput::make('slot_duration')->label('مدت هر نوبت (دقیقه)')
                ->numeric()->required()->default(15)->minValue(5),
            Toggle::make('is_active')->label('فعال')->default(true),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('day_of_week')->label('روز')
                ->formatStateUsing(fn ($state) => Schedule::DAYS[$state] ?? ''),
            TextColumn::make('start_time')->label('شروع'),
            TextColumn::make('end_time')->label('پایان'),
            TextColumn::make('slot_duration')->label('مدت (دقیقه)'),
            IconColumn::make('is_active')->label('فعال')->boolean(),
        ])
            ->headerActions([Actions\CreateAction::make()])
            ->recordActions([Actions\EditAction::make(), Actions\DeleteAction::make()]);
    }
}
