<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillGenerationBatch extends Model
{
    protected $fillable = [
        'batch_id', 'created_by', 'year', 'bill_type_id', 'due_date',
        'criteria', 'total_shops', 'processed_count', 'created_count',
        'skipped_count', 'failed_count', 'errors', 'status',
        'started_at', 'completed_at',
    ];

    protected $casts = [
        'criteria'       => 'array',
        'errors'         => 'array',
        'due_date'       => 'date',
        'started_at'     => 'datetime',
        'completed_at'   => 'datetime',
        'total_shops'    => 'integer',
        'processed_count'=> 'integer',
        'created_count'  => 'integer',
        'skipped_count'  => 'integer',
        'failed_count'   => 'integer',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function billType(): BelongsTo
    {
        return $this->belongsTo(BillType::class);
    }

    public function getProgressPercentAttribute(): int
    {
        if ($this->total_shops === 0) return 0;
        return (int) round(($this->processed_count / $this->total_shops) * 100);
    }

    public function getIsRunningAttribute(): bool
    {
        return in_array($this->status, ['pending', 'processing']);
    }

    public function incrementProcessed(bool $created, bool $failed = false): void
    {
        $this->increment('processed_count');

        if ($failed) {
            $this->increment('failed_count');
        } elseif ($created) {
            $this->increment('created_count');
        } else {
            $this->increment('skipped_count');
        }
    }

    public function markCompleted(): void
    {
        $this->update([
            'status'       => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function markFailed(string $reason): void
    {
        $this->update([
            'status'       => 'failed',
            'completed_at' => now(),
            'errors'       => array_merge($this->errors ?? [], [['reason' => $reason, 'at' => now()->toIso8601String()]]),
        ]);
    }
}
