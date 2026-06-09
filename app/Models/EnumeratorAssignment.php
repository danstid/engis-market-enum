<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EnumeratorAssignment extends Model
{
    protected $fillable = [
        'enumerator_id', 'market_id', 'market_line_id',
        'assigned_date', 'assigned_by', 'notes', 'cluster_id',
    ];

    protected $casts = [
        'assigned_date' => 'date',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function enumerator(): BelongsTo
    {
        return $this->belongsTo(Enumerator::class);
    }

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function line(): BelongsTo
    {
        return $this->belongsTo(MarketLine::class, 'market_line_id');
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeForDate($query, string $date)
    {
        return $query->where('assigned_date', $date);
    }

    public function scopeToday($query)
    {
        return $query->where('assigned_date', today()->toDateString());
    }

    public function scopeActive($query)
    {
        return $query->where('assigned_date', '>=', today()->toDateString());
    }
}
