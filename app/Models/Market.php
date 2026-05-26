<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Market extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'code', 'lga', 'address', 'status', 'managed_by',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    // geometry is handled raw via DB::statement / selectRaw
    public function getGeometryAsGeoJsonAttribute(): ?array
    {
        if (! $this->geometry_raw) {
            return null;
        }

        return json_decode($this->geometry_raw, true);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(MarketLine::class);
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
