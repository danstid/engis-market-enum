<?php

namespace App\Jobs;

use App\Models\Payment;
use App\Services\ReceiptService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendPaymentReceiptJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 30;

    public function __construct(private readonly Payment $payment)
    {
        $this->onQueue('receipts');
    }

    public function handle(ReceiptService $receiptService): void
    {
        try {
            $receiptService->generate($this->payment);
        } catch (\Throwable $e) {
            Log::error('Receipt generation failed', [
                'payment_id' => $this->payment->id,
                'error'      => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
