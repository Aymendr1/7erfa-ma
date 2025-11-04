<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $table = 'settings';
    public $timestamps = true;

    protected $fillable = ['key', 'value'];

    /** Cache key used for all settings */
    protected const CACHE_KEY = 'settings.all';

    protected static function booted(): void
    {
        // Invalidate cache whenever a row changes
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    /** Return all key/value pairs from cache (or DB if cold). */
    public static function allCached(): array
    {
        return Cache::rememberForever(static::CACHE_KEY, function () {
            return static::query()->pluck('value', 'key')->toArray();
        });
    }

    /** Read a setting with a default. */
    public static function get(string $key, $default = null)
    {
        $all = static::allCached();
        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    /** Create/Update a single setting. */
    public static function set(string $key, $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        static::flushCache();
    }

    /** Create/Update multiple settings at once. */
    public static function setMany(array $pairs): void
    {
        foreach ($pairs as $key => $value) {
            static::query()->updateOrCreate(['key' => (string) $key], ['value' => $value]);
        }
        static::flushCache();
    }

    /** Manually clear the settings cache. */
    public static function flushCache(): void
    {
        Cache::forget(static::CACHE_KEY);
    }
}
