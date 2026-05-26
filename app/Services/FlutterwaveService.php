<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FlutterwaveService
{
    private string $secretKey;
    private string $baseUrl = 'https://api.flutterwave.com/v3';

    public function __construct()
    {
        $this->secretKey = config('services.flutterwave.secret_key');
    }

    public function initialize(array $params): array
    {
        $response = Http::withToken($this->secretKey)
            ->post("{$this->baseUrl}/payments", [
                'tx_ref'       => $params['reference'],
                'amount'       => $params['amount'],
                'currency'     => 'NGN',
                'redirect_url' => $params['callback_url'] ?? config('app.url'),
                'customer'     => [
                    'email'       => $params['email'],
                    'phonenumber' => $params['phone'] ?? null,
                    'name'        => $params['name'] ?? null,
                ],
                'meta'         => $params['metadata'] ?? [],
            ]);

        if (! $response->successful() || ($response->json('status') !== 'success')) {
            Log::error('Flutterwave initialize failed', ['response' => $response->json()]);
            throw new \RuntimeException('Payment initialization failed: ' . $response->json('message', 'Unknown error'));
        }

        return $response->json('data');
    }

    public function verify(string $transactionId): array
    {
        $response = Http::withToken($this->secretKey)
            ->get("{$this->baseUrl}/transactions/{$transactionId}/verify");

        if (! $response->successful()) {
            Log::error('Flutterwave verify failed', ['id' => $transactionId, 'response' => $response->json()]);
            throw new \RuntimeException('Payment verification failed: ' . $response->json('message', 'Unknown error'));
        }

        return $response->json('data');
    }

    public function isSuccess(array $data): bool
    {
        return ($data['status'] ?? '') === 'successful';
    }

    public function getAmount(array $data): float
    {
        return (float) ($data['amount'] ?? 0);
    }
}
