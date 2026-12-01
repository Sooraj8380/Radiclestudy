<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    use HasFactory;

    protected $table = 'app_settings';

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    /**
     * Get a setting value by key, returning default if not found.
     */
    public static function get(string $key, $default = null)
    {
        return Cache::remember("app_setting_{$key}", 3600, function () use ($key, $default) {
            $record = static::where('key', $key)->first();
            if ($record === null) {
                return $default;
            }

            $val = $record->value;
            // Decode JSON if applicable
            if (is_string($val) && (str_starts_with($val, '{') || str_starts_with($val, '['))) {
                $decoded = json_decode($val, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    return $decoded;
                }
            }

            return $val;
        });
    }

    /**
     * Set / update a setting value by key.
     */
    public static function set(string $key, $value, string $group = 'general'): self
    {
        $storedValue = is_array($value) || is_object($value) ? json_encode($value) : (string) $value;

        $record = static::updateOrCreate(
            ['key' => $key],
            ['value' => $storedValue, 'group' => $group]
        );

        Cache::forget("app_setting_{$key}");

        return $record;
    }

    /**
     * Determine if a setting exists.
     */
    public static function has(string $key): bool
    {
        return static::where('key', $key)->exists();
    }
}

