<?php

namespace App\Models;

use App\Enums\DocumentType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MedicalDocument extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'documentable_type', 'documentable_id',
        'uploaded_by', 'title', 'description', 'type',
    ];

    protected function casts(): array
    {
        return ['type' => DocumentType::class];
    }

    public function documentable(): MorphTo   { return $this->morphTo(); }
    public function uploadedBy(): BelongsTo    { return $this->belongsTo(User::class, 'uploaded_by'); }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('files')
            ->acceptsMimeTypes([
                'application/pdf', 'image/jpeg', 'image/png', 'application/dicom',
            ])
            ->singleFile();
    }
}
