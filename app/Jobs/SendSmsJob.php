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

    public int $tries  = 3;
    public int $backoff = 60;

    public function __construct(
        private readonly Shop   $shop,
        private readonly string $eventType,
        private readonly array  $data = []
    ) {
        $this->onQueue('sms');
    }

    public function handle(SmsService $smsService): void
    {
        if (! FeatureFlag::isEnabled('sms_notifications')) {
            return;
        }

        $phone = $this->shop->owner_phone;
        if (! $phone) return;

        $message = $this->buildMessage();
        $smsService->send($phone, $message, $this->eventType, $this->shop);
    }

    private function buildMessage(): string
    {
        $name = $this->shop->owner_name ?? 'Shop Owner';

        return match ($this->eventType) {
            'bill_generated'    => "Dear {$name}, your {$this->data['year']} market bill of NGN " . number_format($this->data['amount'], 2) . " has been generated. Bill No: {$this->data['bill_number']}. - IMERMS",
            'payment_confirmed' => "Dear {$name}, payment of NGN " . number_format($this->data['payment']->amount, 2) . " received. Receipt: {$this->data['payment']->receipt?->receipt_number}. - IMERMS",
            'payment_failed'    => "Dear {$name}, your payment could not be completed. Please try again or visit your market office. - IMERMS",
            'bill_reminder'     => "Dear {$name}, your {$this->data['year']} market bill of NGN " . number_format($this->data['amount'], 2) . " is due on {$this->data['due_date']}. Please pay promptly. - IMERMS",
            'custom'            => $this->data['message'] ?? "Dear {$name}, you have a notification from IMERMS.",
            default             => "Dear {$name}, you have a notification from IMERMS. Please contact your market office.",
        };
    }
}
