<?php

namespace App\Filament\Admin\Resources\DoctorProfiles\RelationManagers;

use Filament\Actions;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviews';

    protected static ?string $title = 'نظرات بیماران';

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('patientProfile.user.name')->label('بیمار')->default('—'),
            TextColumn::make('rating')->label('امتیاز')->badge()->color('warning')
                ->formatStateUsing(fn ($state) => str_repeat('★', $state)),
            TextColumn::make('comment')->label('نظر')->limit(60)->wrap(),
            IconColumn::make('is_approved')->label('تأیید شده')->boolean(),
            TextColumn::make('created_at')->label('تاریخ')->since(),
        ])
            ->recordActions([
                Actions\Action::make('approve')->label('تأیید')->icon('heroicon-o-check')
                    ->color('success')->visible(fn ($record) => ! $record->is_approved)
                    ->action(fn ($record) => $record->update(['is_approved' => true, 'approved_at' => now()])),
                Actions\Action::make('reject')->label('رد')->icon('heroicon-o-x-mark')
                    ->color('danger')->visible(fn ($record) => $record->is_approved)
                    ->action(fn ($record) => $record->update(['is_approved' => false, 'approved_at' => null])),
            ]);
    }
}
