<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Stall extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'market_id', 'market_line_id', 'stall_number',
        'qr_code_string', 'barcode_string',
        'gps_lat', 'gps_lng',
        'dimensions_length', 'dimensions_width', 'dimensions_unit',
        'business_category', 'rent_tier', 'annual_rent_amount',
        'lessee_name', 'lessee_phone', 'lessee_email',
        'operational_status', 'verification_status',
        'media_photos',
        'enumerated_by', 'enumerated_at',
        'client_uuid', 'sync_batch_id', 'client_timestamp',
    ];

    protected $casts = [
        'dimensions_length'  => 'decimal:2',
        'dimensions_width'   => 'decimal:2',
        'annual_rent_amount' => 'decimal:2',
        'gps_lat'            => 'decimal:7',
        'gps_lng'            => 'decimal:7',
        'media_photos'       => 'array',
        'enumerated_at'      => 'datetime',
        'client_timestamp'   => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function line(): BelongsTo
    {
        return $this->belongsTo(MarketLine::class, 'market_line_id');
    }

    public function enumerator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'enumerated_by');
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopePendingVerification($query)
    {
        return $query->where('verification_status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('verification_status', 'approved');
    }

    public function scopeByLga($query, string $lga)
    {
        return $query->whereHas('market', fn ($q) => $q->where('lga', $lga));
    }

    public function scopeActive($query)
    {
        return $query->where('operational_status', 'active');
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    public function getSquareFootageAttribute(): ?float
    {
        if ($this->dimensions_length && $this->dimensions_width) {
            return round((float) $this->dimensions_length * (float) $this->dimensions_width, 2);
        }
        return null;
    }

    public function getFullAddressAttribute(): string
    {
        return implode(', ', array_filter([
            $this->stall_number,
            $this->line?->name,
            $this->market?->name,
            $this->market?->lga,
        ]));
    }

    public function getRentStatusAttribute(): string
    {
        return $this->operational_status === 'active' && $this->lessee_name
            ? 'occupied'
            : 'vacant';
    }

    public function getIsEnumeratedAttribute(): bool
    {
        return $this->enumerated_at !== null;
    }
}
