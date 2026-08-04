<?php

namespace App\Filament\Patient\Widgets;

use App\Enums\DocumentType;
use App\Filament\Concerns\ScopesDocumentsToPatient;
use App\Models\MedicalDocument;
use App\Support\Jalali;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class MyPrescriptionsWidget extends TableWidget
{
    use ScopesDocumentsToPatient;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('نسخه‌های من')
            ->query(
                static::scopeDocumentsToPatient(
                    MedicalDocument::query()
                        ->where('type', DocumentType::Prescription->value)
                        ->with('uploadedBy')
                        ->latest('id')
                )
            )
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('نسخه‌ای برای شما ثبت نشده است.')
            ->columns([
                TextColumn::make('title')->label('عنوان')->limit(40),
                TextColumn::make('uploadedBy.name')->label('پزشک'),
                TextColumn::make('created_at')->label('تاریخ')
                    ->formatStateUsing(fn ($state) => Jalali::dateTime($state)),
            ])
            ->recordActions([
                Action::make('download')
                    ->label('دانلود')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->visible(fn (MedicalDocument $record) => $record->getMedia('files')->isNotEmpty())
                    ->url(fn (MedicalDocument $record) => $record->getFirstMediaUrl('files'))
                    ->openUrlInNewTab(),
            ]);
    }
}
