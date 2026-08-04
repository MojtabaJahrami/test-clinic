<?php

namespace App\Filament\Concerns;

use App\Enums\DocumentType;
use App\Models\MedicalDocument;
use App\Models\PatientProfile;
use App\Support\Jalali;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\Facades\Storage;

/**
 * فرم، ستون‌ها و اکشن‌های مشترک اسناد پزشکی (شامل نسخه‌ها).
 *
 * فایل ابتدا در دیسک local ذخیره و سپس به MediaLibrary منتقل می‌شود؛ همان
 * الگویی که در RelationManagerهای موجود استفاده شده است.
 */
trait MedicalDocumentSchema
{
    /**
     * @return array<int, mixed>
     */
    protected static function documentFormComponents(?DocumentType $fixedType = null): array
    {
        return [
            TextInput::make('title')
                ->label('عنوان')
                ->required()
                ->maxLength(200),

            $fixedType
                ? Hidden::make('type')->default($fixedType->value)
                : Select::make('type')
                    ->label('نوع سند')
                    ->options(DocumentType::options())
                    ->default(DocumentType::Other->value)
                    ->required()
                    ->native(false),

            Textarea::make('description')
                ->label($fixedType === DocumentType::Prescription ? 'اقلام نسخه و دستور مصرف' : 'توضیحات')
                ->rows(4)
                ->columnSpanFull(),

            FileUpload::make('file')
                ->label('فایل پیوست')
                ->acceptedFileTypes([
                    'application/pdf',
                    'image/jpeg',
                    'image/png',
                    'application/dicom',
                ])
                ->maxSize(10240) // 10MB
                ->directory('medical-documents-tmp')
                ->disk('local')
                ->visibility('private')
                // این فیلد در دیتابیس ذخیره نمی‌شود؛ فقط برای دریافت فایل موقت است.
                ->dehydrated(fn ($state) => filled($state))
                ->helperText('فرمت‌های مجاز: PDF، JPG، PNG، DICOM — حداکثر ۱۰ مگابایت')
                ->downloadable()
                ->previewable(false)
                ->columnSpanFull(),
        ];
    }

    /**
     * @return array<int, mixed>
     */
    protected static function documentColumns(bool $withType = true): array
    {
        return array_values(array_filter([
            TextColumn::make('title')->label('عنوان')->searchable()->limit(40),

            $withType
                ? TextColumn::make('type')->label('نوع')
                    ->formatStateUsing(fn ($s) => $s?->label())
                    ->badge()
                    ->color(fn ($s) => match ($s) {
                        DocumentType::Lab => 'warning',
                        DocumentType::Imaging => 'info',
                        DocumentType::Letter => 'success',
                        DocumentType::Prescription => 'primary',
                        default => 'gray',
                    })
                : null,

            TextColumn::make('uploadedBy.name')->label('ثبت‌کننده')->toggleable(),

            TextColumn::make('has_media')->label('فایل')
                ->getStateUsing(fn (MedicalDocument $record) => $record->getMedia('files')->isNotEmpty() ? 'دارد' : '—')
                ->badge()
                ->color(fn ($state) => $state === 'دارد' ? 'success' : 'gray'),

            TextColumn::make('created_at')->label('تاریخ ثبت')
                ->formatStateUsing(fn ($state) => Jalali::dateTime($state))
                ->sortable(),
        ]));
    }

    /**
     * انتخاب بیمار به‌عنوان مالک سند (رابطه‌ی چندریختی documentable).
     *
     * در Resourceهای مستقل (خارج از RelationManager نوبت) سند به پروفایل بیمار
     * متصل می‌شود؛ بنابراین documentable_type ثابت است و فقط شناسه انتخاب می‌شود.
     *
     * @param  null|callable(): array<int, string>  $patientOptions
     * @return array<int, mixed>
     */
    protected static function patientTargetComponents(?callable $patientOptions = null): array
    {
        return [
            Hidden::make('documentable_type')
                ->default(PatientProfile::class),

            Select::make('documentable_id')
                ->label('بیمار')
                ->options($patientOptions ?? fn () => PatientProfile::query()
                    ->with('user')
                    ->get()
                    ->pluck('user.name', 'id')
                    ->all())
                ->searchable()
                ->required()
                ->columnSpanFull(),
        ];
    }

    /** انتقال فایل موقت به MediaLibrary پس از ذخیره‌ی رکورد. */
    protected static function attachUploadedFile(MedicalDocument $record, array $data, bool $replace = false): void
    {
        if (empty($data['file']) || ! is_string($data['file'])) {
            return;
        }

        if ($replace) {
            $record->clearMediaCollection('files');
        }

        $path = Storage::disk('local')->path($data['file']);
        if (is_file($path)) {
            $record->addMedia($path)->toMediaCollection('files');
            Storage::disk('local')->delete($data['file']);
        }
    }

    protected static function downloadAction(): Actions\Action
    {
        return Actions\Action::make('download')
            ->label('دانلود')
            ->icon('heroicon-o-arrow-down-tray')
            ->visible(fn (MedicalDocument $record) => $record->getMedia('files')->isNotEmpty())
            ->url(fn (MedicalDocument $record) => $record->getFirstMediaUrl('files'))
            ->openUrlInNewTab();
    }
}
