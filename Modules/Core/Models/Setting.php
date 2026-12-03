<?php

namespace Modules\Core\Models;

use Illuminate\Support\Facades\Cache;

/**
 * Key/value application settings, scoped per database (central or tenant).
 */
class Setting extends BaseModel
{
    protected $table = 'settings';

    protected $fillable = ['key', 'value', 'group'];

    public static function get(string $key, mixed $default = null): mixed
    {
        try {
            return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
                $setting = static::query()->where('key', $key)->first();

                return $setting?->value ?? $default;
            });
        } catch (\Throwable) {
            return $default;
        }
    }

    public static function put(string $key, mixed $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);

        Cache::forget("setting.{$key}");
    }
}
