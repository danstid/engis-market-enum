<?php

namespace App\Jobs;

use App\Models\FeatureFlag;
use App\Models\Shop;
use App\Services\SmsService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendSmsJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(
        private readonly Shop $shop,
        private readonly string $eventType,
        private readonly array $data = []
    ) {
        $this->onQueue('sms');
    }

    public function handle(SmsService $smsService): void
    {
        if (! FeatureFlag::isEnabled('sms_notifications')) {
            return;
        }

        $message = $this->buildMessage();
        $smsService->send($this->shop->occupant_phone, $message, $this->eventType, $this->shop);
    }

    private function buildMessage(): string
    {
        $shop = $this->shop;

        return match ($this->eventType) {
            'bill_generated' => "Dear {$shop->occupant_name}, your {$this->data['year']} market bill of NGN " . number_format($this->data['amount'], 2) . " has been generated. Bill No: {$this->data['bill_number']}. - IMERMS",
            'payment_confirmed' => "Dear {$shop->occupant_name}, payment of NGN " . number_format($this->data['payment']->amount, 2) . " received. Receipt: {$this->data['payment']->receipt?->receipt_number}. - IMERMS",
            'bill_reminder' => "Dear {$shop->occupant_name}, your {$this->data['year']} market bill of NGN " . number_format($this->data['amount'], 2) . " is due on {$this->data['due_date']}. Please pay promptly. - IMERMS",
            default => "Dear {$shop->occupant_name}, you have a notification from IMERMS. Please contact your market office.",
        };
    }
}
