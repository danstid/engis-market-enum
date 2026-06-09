<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enumerator extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'phone', 'staff_id', 'assigned_markets', 'assigned_lines', 'status',
    ];

    protected $casts = [
        'assigned_markets' => 'array',
        'assigned_lines'   => 'array',
        'status'           => 'string',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }

    public function isAssignedToMarket(int $marketId): bool
    {
        return in_array($marketId, $this->assigned_markets ?? []);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
