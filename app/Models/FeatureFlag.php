<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class FeatureFlag extends Model
{
    protected $fillable = ['key', 'enabled', 'description'];

    protected $casts = ['enabled' => 'boolean'];

    public static function isEnabled(string $key): bool
    {
        return Cache::remember("feature_flag:{$key}", 300, function () use ($key) {
            $envKey = 'FEATURE_' . strtoupper($key);
            $envValue = env($envKey);

            if ($envValue !== null) {
                return filter_var($envValue, FILTER_VALIDATE_BOOLEAN);
            }

            return static::where('key', $key)->value('enabled') ?? false;
        });
    }
}
