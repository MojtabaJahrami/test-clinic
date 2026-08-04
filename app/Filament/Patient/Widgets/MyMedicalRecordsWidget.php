<?php

namespace App\Filament\Patient\Widgets;

use App\Enums\DocumentType;
use App\Filament\Concerns\ScopesDocumentsToPatient;
use App\Models\MedicalDocument;
use App\Support\Jalali;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class MyMedicalRecordsWidget extends TableWidget
{
    use ScopesDocumentsToPatient;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('آخرین اسناد پرونده من')
            ->query(
                static::scopeDocumentsToPatient(
                    MedicalDocument::query()
                        ->where('type', '!=', DocumentType::Prescription->value)
                        ->with('uploadedBy')
                        ->latest('id')
                )
            )
            ->paginated([5, 10])
            ->defaultPaginationPageOption(5)
            ->emptyStateHeading('سندی در پرونده شما ثبت نشده است.')
            ->columns([
                TextColumn::make('title')->label('عنوان')->limit(40),
                TextColumn::make('type')->label('نوع')->badge()
                    ->formatStateUsing(fn ($state) => $state?->label()),
                TextColumn::make('created_at')->label('تاریخ ثبت')
                    ->formatStateUsing(fn ($state) => Jalali::dateTime($state)),
            ]);
    }
}
