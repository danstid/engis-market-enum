<?php

namespace Database\Factories;

use App\Models\Bill;
use App\Models\BillType;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BillFactory extends Factory
{
    public function definition(): array
    {
        $shop      = Shop::inRandomOrder()->first();
        $billType  = BillType::inRandomOrder()->first();
        $amount    = $this->faker->randomFloat(2, 10000, 150000);
        $penalty   = 0.00;
        $status    = $this->faker->weightedRandomElement(
            ['unpaid', 'partial', 'paid', 'overdue'],
            [40, 20, 30, 10]
        );

        $amountPaid = match ($status) {
            'paid'    => $amount,
            'partial' => round($amount * $this->faker->randomFloat(2, 0.1, 0.9), 2),
            default   => 0.00,
        };

        $paidAt = in_array($status, ['paid']) ? $this->faker->dateTimeBetween('-1 year', 'now') : null;

        return [
            'bill_number'    => $this->generateBillNumber(),
            'shop_id'        => $shop?->id ?? Shop::factory(),
            'bill_type_id'   => $billType?->id ?? BillType::factory(),
            'year'           => 2026,
            'quarter'        => null,
            'month'          => null,
            'amount'         => $amount,
            'penalty_amount' => $penalty,
            'total_amount'   => $amount + $penalty,
            'due_date'       => now()->setYear(2026)->endOfYear()->format('Y-m-d'),
            'status'         => $status,
            'amount_paid'    => $amountPaid,
            'paid_at'        => $paidAt,
            'generated_by'   => User::inRandomOrder()->value('id'),
        ];
    }

    // ── Named states ───────────────────────────────────────────────────────────

    public function unpaid(): static
    {
        return $this->state([
            'status'      => 'unpaid',
            'amount_paid' => 0.00,
            'paid_at'     => null,
        ]);
    }

    public function paid(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'status'      => 'paid',
                'amount_paid' => $attributes['total_amount'],
                'paid_at'     => now(),
            ];
        });
    }

    public function overdue(): static
    {
        return $this->state([
            'status'      => 'overdue',
            'amount_paid' => 0.00,
            'paid_at'     => null,
            'due_date'    => now()->subMonths(3)->format('Y-m-d'),
        ]);
    }

    public function forYear(int $year): static
    {
        return $this->state([
            'year'     => $year,
            'due_date' => now()->setYear($year)->endOfYear()->format('Y-m-d'),
        ]);
    }

    public function forShop(int $shopId): static
    {
        return $this->state(['shop_id' => $shopId]);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function generateBillNumber(): string
    {
        return 'BILL-' . date('Y') . '-' . strtoupper(Str::random(8));
    }
}
