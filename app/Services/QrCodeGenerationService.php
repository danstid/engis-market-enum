<?php

namespace App\Services;

use App\Models\Stall;

class QrCodeGenerationService
{
    /**
     * Generate a verifiable HMAC-SHA256 QR string for a stall.
     * Format: STALL|{id}|{market_code}|{created_at_unix}
     * Signed with APP_KEY — can be verified in the field.
     */
    public function generate(Stall $stall): string
    {
        $payload = implode('|', [
            'STALL',
            $stall->id,
            strtoupper($stall->market->code ?? 'UNKNOWN'),
            $stall->created_at->timestamp,
        ]);

        $signature = strtoupper(
            substr(hash_hmac('sha256', $payload, config('app.key')), 0, 16)
        );

        return "ENGIS-{$stall->stall_number}-{$signature}";
    }

    /**
     * Verify a QR string belongs to a given stall.
     */
    public function verify(string $qrString, Stall $stall): bool
    {
        return hash_equals($this->generate($stall), $qrString);
    }
}
