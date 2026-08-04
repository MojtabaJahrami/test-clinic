<?php

namespace App\Filament\Patient\Resources\MedicalRecords;

use App\Enums\DocumentType;
use App\Filament\Concerns\MedicalDocumentSchema;
use App\Filament\Concerns\ScopesDocumentsToPatient;
use App\Models\MedicalDocument;
use Filament\Resources\Resource;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * پرونده‌ی پزشکی بیمار — فقط مشاهده و دانلود.
 */
class MedicalRecordResource extends Resource
{
    use MedicalDocumentSchema;
    use ScopesDocumentsToPatient;

    protected static ?string $model = MedicalDocument::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $modelLabel = 'سند پزشکی';

    protected static ?string $pluralModelLabel = 'پرونده پزشکی من';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns(static::documentColumns())
            ->filters([
                SelectFilter::make('type')->label('نوع سند')
                    ->options(DocumentType::options())
                    ->multiple(),
            ])
            ->recordActions([
                static::downloadAction(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return static::scopeDocumentsToPatient(
            parent::getEloquentQuery()
                ->where('type', '!=', DocumentType::Prescription->value)
                ->with('uploadedBy'),
        );
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMedicalRecords::route('/'),
        ];
    }
}
