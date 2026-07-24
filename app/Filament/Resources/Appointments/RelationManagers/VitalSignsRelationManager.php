<?php

namespace App\Filament\Resources\Appointments\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VitalSignsRelationManager extends RelationManager
{
    protected static string $relationship = 'vitalSign';
    protected static ?string $title = 'علائم حیاتی';

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('blood_pressure')->label('فشار خون'),
            TextColumn::make('temperature')->label('دما'),
            TextColumn::make('weight')->label('وزن'),
            TextColumn::make('blood_sugar')->label('قند خون'),
            TextColumn::make('created_at')->label('تاریخ ثبت')->dateTime(),
        ]);
    }
}
