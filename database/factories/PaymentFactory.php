<?php

namespace Database\Factories;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Receipt;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        $bill    = Bill::inRandomOrder()->first();
        $shop    = $bill ? Shop::find($bill->shop_id) : Shop::inRandomOrder()->first();
        $channel = $this->faker->randomElement(['paystack', 'flutterwave', 'cash', 'bank_transfer', 'pos']);
        $method  = in_array($channel, ['paystack', 'flutterwave']) ? 'online' : $channel;
        $ref     = $this->generateTransactionRef($channel);
        $amount  = $bill ? $bill->total_amount : $this->faker->randomFloat(2, 10000, 150000);

        return [
            'transaction_ref'  => $ref,
            'idempotency_key'  => Str::uuid()->toString(),
            'bill_id'          => $bill?->id ?? Bill::factory(),
            'shop_id'          => $shop?->id ?? Shop::factory(),
            'amount'           => $amount,
            'payment_method'   => $method,
            'payment_channel'  => $channel,
            'gateway_response' => $this->buildGatewayResponse($channel, $ref, $amount),
            'gateway_ref'      => $ref,
            'status'           => 'completed',
            'paid_by'          => User::inRandomOrder()->value('id'),
            'collected_by'     => in_array($method, ['cash', 'pos', 'bank_transfer'])
                ? User::inRandomOrder()->value('id')
                : null,
            'is_offline'       => $method !== 'online',
            'paid_at'          => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function (Payment $payment) {
            // Update the bill's amount_paid and status
            $bill = $payment->bill;
            if ($bill) {
                $newPaid  = (float) $bill->amount_paid + (float) $payment->amount;
                $balance  = (float) $bill->total_amount - $newPaid;
                $bill->update([
                    'amount_paid' => $newPaid,
                    'status'      => $balance <= 0 ? 'paid' : 'partial',
                    'paid_at'     => $balance <= 0 ? $payment->paid_at : null,
                ]);
            }

            // Create receipt
            Receipt::create([
                'receipt_number' => 'RCP-' . strtoupper(Str::random(10)),
                'payment_id'     => $payment->id,
                'bill_id'        => $payment->bill_id,
                'shop_id'        => $payment->shop_id,
                'amount'         => $payment->amount,
                'billing_year'   => $bill?->year ?? now()->year,
                'qr_code'        => Str::uuid()->toString(),
                'generated_at'   => $payment->paid_at ?? now(),
            ]);
        });
    }

    // ── Named states ───────────────────────────────────────────────────────────

    public function paystack(): static
    {
        return $this->state(function () {
            $ref = $this->generateTransactionRef('paystack');
            return [
                'payment_method'  => 'online',
                'payment_channel' => 'paystack',
                'gateway_ref'     => $ref,
                'transaction_ref' => $ref,
                'is_offline'      => false,
            ];
        });
    }

    public function flutterwave(): static
    {
        return $this->state(function () {
            $ref = $this->generateTransactionRef('flutterwave');
            return [
                'payment_method'  => 'online',
                'payment_channel' => 'flutterwave',
                'gateway_ref'     => $ref,
                'transaction_ref' => $ref,
                'is_offline'      => false,
            ];
        });
    }

    public function cash(): static
    {
        return $this->state([
            'payment_method'   => 'cash',
            'payment_channel'  => 'cash',
            'gateway_response' => null,
            'is_offline'       => true,
        ]);
    }

    public function forBill(\App\Models\Bill $bill): static
    {
        return $this->state([
            'bill_id'  => $bill->id,
            'shop_id'  => $bill->shop_id,
            'amount'   => $bill->total_amount,
        ]);
    }

    public function pending(): static
    {
        return $this->state([
            'status'  => 'pending',
            'paid_at' => null,
        ]);
    }

    public function failed(): static
    {
        return $this->state([
            'status'  => 'failed',
            'paid_at' => null,
        ]);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function generateTransactionRef(string $channel): string
    {
        return match ($channel) {
            'paystack'    => 'PSK-' . strtoupper(Str::random(16)),
            'flutterwave' => 'FLW-MOCK-' . strtoupper(Str::random(12)),
            'pos'         => 'POS-' . date('Ymd') . '-' . $this->faker->numerify('######'),
            'bank_transfer' => 'BNK-' . date('Ymd') . '-' . $this->faker->numerify('##########'),
            default       => 'CSH-' . date('Ymd') . '-' . $this->faker->numerify('######'),
        };
    }

    private function buildGatewayResponse(string $channel, string $ref, float $amount): ?array
    {
        return match ($channel) {
            'paystack' => [
                'status'     => 'success',
                'reference'  => $ref,
                'amount'     => (int) ($amount * 100), // Paystack uses kobo
                'currency'   => 'NGN',
                'channel'    => $this->faker->randomElement(['card', 'bank', 'ussd', 'mobile_money']),
                'paid_at'    => now()->toIso8601String(),
                'gateway_response' => 'Successful',
                'authorization' => [
                    'authorization_code' => 'AUTH_' . strtoupper(Str::random(8)),
                    'card_type'          => $this->faker->randomElement(['visa', 'mastercard', 'verve']),
                    'last4'              => $this->faker->numerify('####'),
                    'bank'               => $this->faker->randomElement(['GTBank', 'Access Bank', 'Zenith Bank', 'UBA', 'First Bank']),
                ],
            ],
            'flutterwave' => [
                'status'      => 'successful',
                'tx_ref'      => $ref,
                'flw_ref'     => 'FLW-' . $this->faker->numerify('##########'),
                'amount'      => $amount,
                'currency'    => 'NGN',
                'charged_amount' => $amount,
                'payment_type'   => $this->faker->randomElement(['card', 'banktransfer', 'ussd']),
                'created_at'     => now()->toIso8601String(),
            ],
            default => null,
        };
    }
}
