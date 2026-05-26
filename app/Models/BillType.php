<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'description', 'formula', 'frequency', 'status',
    ];

    protected $casts = [
        'formula'   => 'array',
        'frequency' => 'string',
        'status'    => 'string',
    ];

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    /**
     * Calculate the bill amount for a shop using the formula rules.
     * Formula JSON structure:
     * {
     *   "base": 15000,
     *   "multipliers": [
     *     {"field": "floor_area", "rate": 500}
     *   ],
     *   "fixed_addition": 2000
     * }
     */
    public function calculateAmount(Shop $shop): float
    {
        $formula = $this->formula ?? [];
        $amount  = (float) ($formula['base'] ?? $shop->category->base_rent_amount);

        foreach ($formula['multipliers'] ?? [] as $multiplier) {
            $fieldValue = match ($multiplier['field']) {
                'floor_area' => $shop->floor_area ?? 0,
                default      => 0,
            };
            $amount += $fieldValue * (float) $multiplier['rate'];
        }

        $amount += (float) ($formula['fixed_addition'] ?? 0);

        return round($amount, 2);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
