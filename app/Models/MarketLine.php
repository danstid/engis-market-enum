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
        'market_id', 'name', 'code', 'line_number', 'description',
        'stall_count_capacity', 'current_stall_count', 'category_tags', 'status',
    ];

    protected $casts = [
        'line_number'          => 'integer',
        'stall_count_capacity' => 'integer',
        'current_stall_count'  => 'integer',
        'category_tags'        => 'array',
        'status'               => 'string',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }

    public function stalls(): HasMany
    {
        return $this->hasMany(Stall::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    public function getOccupancyRateAttribute(): float
    {
        if ($this->stall_count_capacity === 0) return 0.0;
        return round(($this->current_stall_count / $this->stall_count_capacity) * 100, 1);
    }

    public function getAvailableSlotsAttribute(): int
    {
        return max(0, $this->stall_count_capacity - $this->current_stall_count);
    }
}
