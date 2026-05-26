<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShopCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'description',
        'base_rent_amount', 'base_insurance_amount', 'status',
    ];

    protected $casts = [
        'base_rent_amount'      => 'decimal:2',
        'base_insurance_amount' => 'decimal:2',
        'status'                => 'string',
    ];

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }

    public function getTotalAnnualFeeAttribute(): float
    {
        return (float) $this->base_rent_amount + (float) $this->base_insurance_amount;
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
