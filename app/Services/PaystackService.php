<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaystackService
{
    private string $secretKey;
    private string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = config('services.paystack.secret_key');
    }

    public function initialize(array $params): array
    {
        $response = Http::withToken($this->secretKey)
            ->post("{$this->baseUrl}/transaction/initialize", [
                'email'        => $params['email'],
                'amount'       => (int) round($params['amount'] * 100), // kobo
                'reference'    => $params['reference'],
                'callback_url' => $params['callback_url'] ?? null,
                'metadata'     => $params['metadata'] ?? [],
            ]);

        if (! $response->successful() || ! ($response->json('status'))) {
            Log::error('Paystack initialize failed', ['response' => $response->json()]);
            throw new \RuntimeException('Payment initialization failed: ' . $response->json('message', 'Unknown error'));
        }

        return $response->json('data');
    }

    public function verify(string $reference): array
    {
        $response = Http::withToken($this->secretKey)
            ->get("{$this->baseUrl}/transaction/verify/{$reference}");

        if (! $response->successful()) {
            Log::error('Paystack verify failed', ['reference' => $reference, 'response' => $response->json()]);
            throw new \RuntimeException('Payment verification failed: ' . $response->json('message', 'Unknown error'));
        }

        return $response->json('data');
    }

    public function isSuccess(array $data): bool
    {
        return ($data['status'] ?? '') === 'success';
    }

    public function getAmount(array $data): float
    {
        return ($data['amount'] ?? 0) / 100; // convert from kobo
    }
}
