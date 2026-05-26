<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class MarketLine extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'market_id', 'name', 'code', 'line_number', 'description', 'status',
    ];

    protected $casts = [
        'line_number' => 'integer',
        'status'      => 'string',
    ];

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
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
