<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Shop extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shop_number', 'market_id', 'market_line_id', 'shop_category_id',
        'owner_name', 'owner_phone', 'owner_email', 'owner_nin',
        'business_name', 'dimensions_length', 'dimensions_width',
        'qr_code_string', 'qr_code_path', 'enumeration_date',
        'enumerator_id', 'status',
    ];

    protected $casts = [
        'dimensions_length' => 'decimal:2',
        'dimensions_width'  => 'decimal:2',
        'enumeration_date'  => 'date',
        'status'            => 'string',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(ShopCategory::class, 'shop_category_id');
    }

    public function enumerator(): BelongsTo
    {
        return $this->belongsTo(Enumerator::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(Receipt::class);
    }

    public function insuranceRecords(): HasMany
    {
        return $this->hasMany(InsuranceRecord::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ShopPhoto::class)->orderBy('sort_order');
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(ImermsNotification::class, 'user_id')
            ->where('user_type', self::class);
    }

    // ── Scoped relationships ───────────────────────────────────────────────────

    public function currentYearBill(): HasOne
    {
        return $this->hasOne(Bill::class)
            ->where('year', now()->year)
            ->latest();
    }

    public function activeInsurance(): HasOne
    {
        return $this->hasOne(InsuranceRecord::class)
            ->where('status', 'active')
            ->latest();
    }

    // ── Computed attributes ────────────────────────────────────────────────────

    public function getFloorAreaAttribute(): ?float
    {
        if ($this->dimensions_length && $this->dimensions_width) {
            return round((float) $this->dimensions_length * (float) $this->dimensions_width, 2);
        }

        return null;
    }

    public function getIsEnumeratedAttribute(): bool
    {
        return $this->enumeration_date !== null;
    }

    /**
     * Set geometry from lat/lng using MySQL 8 ST_GeomFromText.
     */
    public function setGeometry(float $lat, float $lng): void
    {
        DB::statement(
            sprintf(
                "UPDATE shops SET geometry = ST_GeomFromText('POINT(%s %s)', 4326) WHERE id = %d",
                $lng, $lat, $this->id
            )
        );
    }

    /**
     * Get geometry as [lat, lng] array via raw select.
     */
    public static function withGeometry(int $id): ?array
    {
        $row = DB::selectOne(
            'SELECT ST_X(geometry) as lng, ST_Y(geometry) as lat FROM shops WHERE id = ?',
            [$id]
        );

        return $row ? ['lat' => (float) $row->lat, 'lng' => (float) $row->lng] : null;
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeEnumerated($query)
    {
        return $query->whereNotNull('enumeration_date');
    }

    public function scopeInMarket($query, int $marketId)
    {
        return $query->where('market_id', $marketId);
    }
}
