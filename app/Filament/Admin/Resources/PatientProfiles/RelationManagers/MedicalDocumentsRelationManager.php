<?php

namespace App\Filament\Admin\Resources\PatientProfiles\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MedicalDocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'medicalDocuments';

    protected static ?string $title = 'اسناد پزشکی';

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->label('عنوان')->searchable(),
            TextColumn::make('type')->label('نوع')
                ->formatStateUsing(fn ($s) => $s->label())->badge(),
            TextColumn::make('created_at')->label('تاریخ')->date(),
        ]);
    }
}
