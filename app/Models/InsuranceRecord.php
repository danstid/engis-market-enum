<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InsuranceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id', 'bill_id', 'payment_id', 'year',
        'provider_name', 'policy_number', 'amount',
        'start_date', 'expiry_date', 'status',
    ];

    protected $casts = [
        'amount'      => 'decimal:2',
        'start_date'  => 'date',
        'expiry_date' => 'date',
        'year'        => 'integer',
        'status'      => 'string',
    ];

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date->isPast();
    }

    public function getDaysUntilExpiryAttribute(): int
    {
        return max(0, now()->diffInDays($this->expiry_date, false));
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('status', 'active')
            ->where('expiry_date', '<=', now()->addDays($days));
    }
}
