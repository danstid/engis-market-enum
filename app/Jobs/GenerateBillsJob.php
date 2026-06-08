<?php

namespace App\Jobs;

use App\Models\Bill;
use App\Models\BillGenerationBatch;
use App\Models\BillType;
use App\Models\Shop;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class GenerateBillsJob implements ShouldQueue
{
    use Queueable;

    public int $timeout = 600; // 10 minutes
    public int $tries   = 1;   // no retries — idempotent by design

    public function __construct(
        private readonly string $batchId,
        private readonly array  $shopIds,
        private readonly int    $year,
        private readonly int    $billTypeId,
        private readonly string $dueDate,
        private readonly int    $actorId,
        private readonly array  $overrides = [], // [shop_id => amount]
    ) {
        $this->onQueue('bills');
    }

    public function handle(BillingService $billingService): void
    {
        $batch    = BillGenerationBatch::where('batch_id', $this->batchId)->firstOrFail();
        $billType = BillType::findOrFail($this->billTypeId);
        $actor    = User::findOrFail($this->actorId);

        $batch->update(['status' => 'processing', 'started_at' => now()]);

        $errors = [];

        foreach ($this->shopIds as $shopId) {
            try {
                $shop = Shop::with('category')->find($shopId);

                if (! $shop) {
                    $batch->incrementProcessed(false, true);
                    $errors[] = "Shop ID {$shopId} not found.";
                    continue;
                }

                // Check if override amount provided
                $override = $this->overrides[$shopId] ?? null;

                $bill = $billingService->generateForShop($shop, $this->year, $billType, $this->dueDate, $actor);

                // Apply override amount if provided and bill was just created
                if ($override && $bill->wasRecentlyCreated) {
                    $bill->update([
                        'amount'       => $override,
                        'total_amount' => $override + (float) $bill->penalty_amount,
                    ]);
                }

                $batch->incrementProcessed($bill->wasRecentlyCreated);

            } catch (\Throwable $e) {
                Log::error("GenerateBillsJob: shop {$shopId} failed", ['error' => $e->getMessage()]);
                $batch->incrementProcessed(false, true);
                $errors[] = "Shop {$shopId}: {$e->getMessage()}";
            }
        }

        // Persist any errors
        if (! empty($errors)) {
            $existing = $batch->errors ?? [];
            $batch->update(['errors' => array_merge($existing, $errors)]);
        }

        $batch->markCompleted();
    }

    public function failed(\Throwable $e): void
    {
        $batch = BillGenerationBatch::where('batch_id', $this->batchId)->first();
        $batch?->markFailed($e->getMessage());
    }
}
