<?php

namespace App\Services;

use App\Models\Shop;
use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsService
{
    private string $provider;

    public function __construct()
    {
        $this->provider = config('services.sms.provider', 'termii');
    }

    public function send(string $phone, string $message, string $eventType, $notifiable = null): SmsLog
    {
        $log = SmsLog::create([
            'recipient'       => $phone,
            'message'         => $message,
            'provider'        => $this->provider,
            'status'          => 'pending',
            'event_type'      => $eventType,
            'notifiable_id'   => $notifiable?->id,
            'notifiable_type' => $notifiable ? get_class($notifiable) : null,
        ]);

        try {
            $response = match ($this->provider) {
                'termii'         => $this->sendViaTermii($phone, $message),
                'africa_talking' => $this->sendViaAfricasTalking($phone, $message),
                default          => throw new \InvalidArgumentException("Unknown SMS provider: {$this->provider}"),
            };

            $log->update([
                'status'              => 'sent',
                'provider_message_id' => $response['messageId'] ?? null,
                'provider_response'   => $response,
            ]);
        } catch (\Throwable $e) {
            Log::error('SMS send failed', ['phone' => $phone, 'error' => $e->getMessage()]);
            $log->update(['status' => 'failed']);
        }

        return $log->fresh();
    }

    private function sendViaTermii(string $phone, string $message): array
    {
        $response = Http::post('https://api.ng.termii.com/api/sms/send', [
            'to'      => $phone,
            'from'    => config('services.termii.sender_id'),
            'sms'     => $message,
            'type'    => 'plain',
            'channel' => 'generic',
            'api_key' => config('services.termii.api_key'),
        ]);

        return $response->json();
    }

    private function sendViaAfricasTalking(string $phone, string $message): array
    {
        $response = Http::withHeaders([
            'apiKey' => config('services.africa_talking.api_key'),
            'Accept' => 'application/json',
        ])->asForm()->post('https://api.africastalking.com/version1/messaging', [
            'username' => config('services.africa_talking.username'),
            'to'       => $phone,
            'message'  => $message,
        ]);

        return $response->json();
    }
}
