<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\AuditLog;

class Bill extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bill_number', 'shop_id', 'bill_type_id', 'year',
        'quarter', 'month', 'amount', 'penalty_amount',
        'total_amount', 'due_date', 'status', 'amount_paid',
        'paid_at', 'generated_by',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'penalty_amount' => 'decimal:2',
        'total_amount'   => 'decimal:2',
        'amount_paid'    => 'decimal:2',
        'due_date'       => 'date',
        'paid_at'        => 'datetime',
        'year'           => 'integer',
        'quarter'        => 'integer',
        'month'          => 'integer',
        'status'         => 'string',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function billType(): BelongsTo
    {
        return $this->belongsTo(BillType::class);
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(Receipt::class);
    }

    public function auditLogs()
    {
        return AuditLog::forModel(self::class, $this->id)
            ->latest()
            ->limit(10)
            ->get();
    }

    public function insuranceRecord(): HasOne
    {
        return $this->hasOne(InsuranceRecord::class);
    }

    // ── Computed attributes ────────────────────────────────────────────────────

    public function getBalanceAttribute(): float
    {
        return round((float) $this->total_amount - (float) $this->amount_paid, 2);
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->status !== 'paid'
            && $this->due_date !== null
            && $this->due_date->isPast();
    }

    public function getIsPaidAttribute(): bool
    {
        return $this->status === 'paid';
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeUnpaid($query)
    {
        return $query->whereIn('status', ['unpaid', 'partial', 'overdue']);
    }

    public function scopeForYear($query, int $year)
    {
        return $query->where('year', $year);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'paid')
            ->where('due_date', '<', now());
    }
}
