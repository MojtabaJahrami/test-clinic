<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class ClinicSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::rememberForever("clinic_setting_{$key}", function () use ($key, $default) {
            return static::query()->where('key', $key)->value('value') ?? $default;
        });
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("clinic_setting_{$key}");
    }

    protected static function booted(): void
    {
        static::saved(fn (self $s) => Cache::forget("clinic_setting_{$s->key}"));
        static::deleted(fn (self $s) => Cache::forget("clinic_setting_{$s->key}"));
    }
}
