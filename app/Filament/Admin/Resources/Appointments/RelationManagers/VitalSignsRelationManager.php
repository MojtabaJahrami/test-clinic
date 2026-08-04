<?php

namespace App\Filament\Admin\Resources\Appointments\RelationManagers;

use App\Support\Jalali;
use Filament\Actions;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VitalSignsRelationManager extends RelationManager
{
    protected static string $relationship = 'vitalSigns';

    protected static ?string $title = 'علائم حیاتی';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('blood_pressure')
                ->label('فشار خون')
                ->placeholder('مثال: 120/80')
                ->regex('/^\d{2,3}\/\d{2,3}$/')
                ->maxLength(12),

            TextInput::make('temperature')
                ->label('دما (°C)')
                ->numeric()
                ->step('0.1')
                ->minValue(30)
                ->maxValue(45),

            TextInput::make('weight')
                ->label('وزن (کیلوگرم)')
                ->numeric()
                ->step('0.01')
                ->minValue(0)
                ->maxValue(500),

            TextInput::make('blood_sugar')
                ->label('قند خون (mg/dL)')
                ->numeric()
                ->minValue(0)
                ->maxValue(1000),

            Textarea::make('notes')
                ->label('توضیحات')
                ->rows(3)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('blood_pressure')->label('فشار خون')->alignCenter(),
                TextColumn::make('temperature')->label('دما (°C)')
                    ->formatStateUsing(fn ($state) => $state !== null ? number_format((float) $state, 1) : '—')
                    ->alignCenter(),
                TextColumn::make('weight')->label('وزن (kg)')
                    ->formatStateUsing(fn ($state) => $state !== null ? number_format((float) $state, 2) : '—')
                    ->alignCenter(),
                TextColumn::make('blood_sugar')->label('قند خون')
                    ->formatStateUsing(fn ($state) => $state !== null ? number_format((int) $state) : '—')
                    ->alignCenter(),
                TextColumn::make('recordedBy.name')->label('ثبت‌کننده')->toggleable(),
                TextColumn::make('created_at')->label('تاریخ ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::dateTime($state)),
            ])
            ->headerActions([
                Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['recorded_by'] = auth()->id();

                        return $data;
                    }),
            ])
            ->recordActions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }
}
