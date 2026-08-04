<?php

namespace App\Filament\Patient\Resources\Prescriptions;

use App\Enums\DocumentType;
use App\Filament\Concerns\MedicalDocumentSchema;
use App\Filament\Concerns\ScopesDocumentsToPatient;
use App\Models\MedicalDocument;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * نسخه‌های بیمار — فقط مشاهده و دانلود.
 */
class PrescriptionResource extends Resource
{
    use MedicalDocumentSchema;
    use ScopesDocumentsToPatient;

    protected static ?string $model = MedicalDocument::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $modelLabel = 'نسخه';

    protected static ?string $pluralModelLabel = 'نسخه‌های من';

    protected static ?int $navigationSort = 3;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns(static::documentColumns(withType: false))
            ->recordActions([
                static::downloadAction(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return static::scopeDocumentsToPatient(
            parent::getEloquentQuery()
                ->where('type', DocumentType::Prescription->value)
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
            'index' => Pages\ListPrescriptions::route('/'),
        ];
    }
}
