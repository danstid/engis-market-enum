<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Market extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'code', 'lga', 'zone', 'address',
        'boundary_geojson',
        'estimated_stall_count', 'enumerated_stall_count',
        'status', 'managed_by', 'created_by', 'verified_by', 'verified_at',
    ];

    protected $casts = [
        'status'                  => 'string',
        'estimated_stall_count'   => 'integer',
        'enumerated_stall_count'  => 'integer',
        'verified_at'             => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function lines(): HasMany
    {
        return $this->hasMany(MarketLine::class);
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }

    public function stalls(): HasMany
    {
        return $this->hasMany(Stall::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByLga($query, string $lga)
    {
        return $query->where('lga', $lga);
    }

    public function scopePendingEnumeration($query)
    {
        return $query->where('status', 'pending_enumeration');
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    public function getCompletionPercentageAttribute(): float
    {
        if ($this->estimated_stall_count === 0) return 0.0;
        return round(($this->enumerated_stall_count / $this->estimated_stall_count) * 100, 1);
    }

    public function getIsVerifiedAttribute(): bool
    {
        return $this->verified_at !== null;
    }

    public function getBoundaryAttribute(): ?array
    {
        return $this->boundary_geojson ? json_decode($this->boundary_geojson, true) : null;
    }
}
