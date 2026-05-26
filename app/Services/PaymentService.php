<?php

namespace App\Services;

use App\Jobs\SendPaymentReceiptJob;
use App\Jobs\SendSmsJob;
use App\Models\AuditLog;
use App\Models\Bill;
use App\Models\Payment;
use App\Models\Receipt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private readonly PaystackService    $paystack,
        private readonly FlutterwaveService $flutterwave,
        private readonly InsuranceService   $insuranceService,
    ) {}

    // ── Online: Initialize ────────────────────────────────────────────────────

    public function initializeOnline(Bill $bill, string $channel, string $idempotencyKey, ?string $callbackUrl = null): array
    {
        // Idempotency: return existing pending payment
        $existing = Payment::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return ['payment' => $existing, 'checkout_url' => null, 'already_exists' => true];
        }

        abort_if($bill->balance <= 0, 422, 'This bill has no outstanding balance.');

        $shop      = $bill->shop;
        $reference = $this->generateReference();

        $gatewayData = match ($channel) {
            'paystack'    => $this->paystack->initialize([
                'email'        => $shop->owner_email ?? 'noreply@imerms.gov.ng',
                'amount'       => $bill->balance,
                'reference'    => $reference,
                'callback_url' => $callbackUrl,
                'metadata'     => ['bill_id' => $bill->id, 'shop_number' => $shop->shop_number],
            ]),
            'flutterwave' => $this->flutterwave->initialize([
                'email'        => $shop->owner_email ?? 'noreply@imerms.gov.ng',
                'amount'       => $bill->balance,
                'reference'    => $reference,
                'callback_url' => $callbackUrl,
                'name'         => $shop->owner_name,
                'phone'        => $shop->owner_phone,
                'metadata'     => ['bill_id' => $bill->id, 'shop_number' => $shop->shop_number],
            ]),
            default => throw new \InvalidArgumentException("Unsupported channel: {$channel}"),
        };

        $payment = Payment::create([
            'transaction_ref'  => $reference,
            'idempotency_key'  => $idempotencyKey,
            'bill_id'          => $bill->id,
            'shop_id'          => $bill->shop_id,
            'amount'           => $bill->balance,
            'payment_method'   => 'online',
            'payment_channel'  => $channel,
            'gateway_ref'      => $gatewayData['reference'] ?? $gatewayData['id'] ?? $reference,
            'status'           => 'pending',
            'paid_by'          => auth()->id(),
        ]);

        $checkoutUrl = $gatewayData['authorization_url']  // paystack
            ?? $gatewayData['link']                        // flutterwave
            ?? null;

        return ['payment' => $payment, 'checkout_url' => $checkoutUrl, 'already_exists' => false];
    }

    // ── Online: Verify ────────────────────────────────────────────────────────

    public function verifyOnline(string $reference): Payment
    {
        // Idempotency: already processed
        $payment = Payment::where('transaction_ref', $reference)
            ->orWhere('gateway_ref', $reference)
            ->firstOrFail();

        if ($payment->status === 'completed') {
            return $payment->load(['bill', 'shop', 'receipt']);
        }

        try {
            $gatewayData = match ($payment->payment_channel) {
                'paystack'   => $this->paystack->verify($reference),
                'flutterwave'=> $this->flutterwave->verify($reference),
                default      => throw new \RuntimeException("Cannot verify channel: {$payment->payment_channel}"),
            };

            $isSuccess = match ($payment->payment_channel) {
                'paystack'   => $this->paystack->isSuccess($gatewayData),
                'flutterwave'=> $this->flutterwave->isSuccess($gatewayData),
                default      => false,
            };

            return DB::transaction(function () use ($payment, $gatewayData, $isSuccess) {
                $payment->update([
                    'status'           => $isSuccess ? 'completed' : 'failed',
                    'gateway_response' => $gatewayData,
                    'paid_at'          => $isSuccess ? now() : null,
                ]);

                if ($isSuccess) {
                    $this->postPaymentSuccess($payment, $payment->bill);
                } else {
                    Log::warning('Payment verification failed', ['payment_id' => $payment->id, 'gateway' => $gatewayData]);
                    SendSmsJob::dispatch($payment->shop, 'payment_failed', ['payment' => $payment]);
                }

                return $payment->fresh(['bill', 'shop', 'receipt']);
            });
        } catch (\Throwable $e) {
            Log::error('Payment verify exception', ['reference' => $reference, 'error' => $e->getMessage()]);
            throw $e;
        }
    }

    // ── Offline: Cash / Bank Transfer / POS ──────────────────────────────────

    public function recordOffline(Bill $bill, array $data, int $collectorId): Payment
    {
        $idempotencyKey = $data['idempotency_key'];

        $existing = Payment::where('idempotency_key', $idempotencyKey)->first();
        if ($existing) {
            return $existing->load(['bill', 'shop', 'receipt']);
        }

        abort_if($bill->balance <= 0, 422, 'This bill has no outstanding balance.');

        return DB::transaction(function () use ($bill, $data, $collectorId) {
            $payment = Payment::create([
                'transaction_ref'  => $this->generateReference(),
                'idempotency_key'  => $data['idempotency_key'],
                'bill_id'          => $bill->id,
                'shop_id'          => $bill->shop_id,
                'amount'           => $data['amount'],
                'payment_method'   => $data['payment_method'],
                'payment_channel'  => $data['payment_method'],
                'gateway_ref'      => $data['bank_ref'] ?? null,
                'status'           => 'completed',
                'collected_by'     => $collectorId,
                'is_offline'       => true,
                'paid_at'          => $data['paid_at'] ?? now(),
            ]);

            $this->postPaymentSuccess($payment, $bill);

            return $payment->fresh(['bill', 'shop', 'receipt']);
        });
    }

    // ── Shared post-payment logic ─────────────────────────────────────────────

    private function postPaymentSuccess(Payment $payment, Bill $bill): void
    {
        $bill->refresh();
        $newPaid  = (float) $bill->amount_paid + (float) $payment->amount;
        $balance  = (float) $bill->total_amount + (float) $bill->penalty_amount - $newPaid;

        $bill->update([
            'amount_paid' => $newPaid,
            'status'      => $balance <= 0 ? 'paid' : 'partial',
            'paid_at'     => $balance <= 0 ? now() : null,
        ]);

        AuditLog::record('payment_recorded', $payment, [], [
            'amount'  => $payment->amount,
            'method'  => $payment->payment_method,
            'bill_id' => $bill->id,
            'balance' => max(0, $balance),
        ]);

        // Create receipt record (PDF generated async)
        $receipt = Receipt::firstOrCreate(
            ['payment_id' => $payment->id],
            [
                'receipt_number' => 'RCP-' . strtoupper(Str::random(10)),
                'bill_id'        => $bill->id,
                'shop_id'        => $bill->shop_id,
                'amount'         => $payment->amount,
                'billing_year'   => $bill->year,
                'qr_code'        => Str::uuid()->toString(),
                'generated_at'   => now(),
            ]
        );

        if ($bill->fresh()->status === 'paid') {
            $this->insuranceService->activateForBill($bill->fresh());
        }

        SendPaymentReceiptJob::dispatch($payment->fresh());
        SendSmsJob::dispatch($bill->shop, 'payment_confirmed', ['payment' => $payment->fresh()]);
    }

    private function generateReference(): string
    {
        return 'IMERMS-' . strtoupper(Str::random(12));
    }
}
