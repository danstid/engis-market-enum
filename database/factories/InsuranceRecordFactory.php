<?php

namespace Database\Factories;

use App\Models\Bill;
use App\Models\InsuranceRecord;
use App\Models\Payment;
use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class InsuranceRecordFactory extends Factory
{
    private static array $providers = [
        'AIICO Insurance Plc',
        'Leadway Assurance Company',
        'AXA Mansard Insurance',
        'Custodian Investment Plc',
        'NEM Insurance Plc',
        'Cornerstone Insurance Plc',
        'Sovereign Trust Insurance',
        'Mutual Benefits Assurance',
        'Consolidated Hallmark Insurance',
        'Regency Alliance Insurance',
    ];

    public function definition(): array
    {
        $shop  = Shop::active()->inRandomOrder()->first();
        $bill  = $shop ? Bill::where('shop_id', $shop->id)->inRandomOrder()->first() : null;
        $year  = 2026;

        // Default: active (70% of records)
        $startDate  = now()->setYear($year)->startOfYear();
        $expiryDate = now()->setYear($year)->endOfYear();

        return [
            'shop_id'       => $shop?->id ?? Shop::factory(),
            'bill_id'       => $bill?->id ?? Bill::factory(),
            'payment_id'    => Payment::inRandomOrder()->value('id'),
            'year'          => $year,
            'provider_name' => $this->faker->randomElement(self::$providers),
            'policy_number' => $this->generatePolicyNumber(),
            'amount'        => $this->faker->randomFloat(2, 5000, 30000),
            'start_date'    => $startDate->format('Y-m-d'),
            'expiry_date'   => $expiryDate->format('Y-m-d'),
            'status'        => 'active',
        ];
    }

    // ── Named states ───────────────────────────────────────────────────────────

    public function active(): static
    {
        return $this->state(function () {
            $year = 2026;
            return [
                'year'        => $year,
                'start_date'  => now()->setYear($year)->startOfYear()->format('Y-m-d'),
                'expiry_date' => now()->setYear($year)->endOfYear()->format('Y-m-d'),
                'status'      => 'active',
            ];
        });
    }

    public function expired(): static
    {
        return $this->state(function () {
            $year = $this->faker->randomElement([2023, 2024, 2025]);
            return [
                'year'        => $year,
                'start_date'  => now()->setYear($year)->startOfYear()->format('Y-m-d'),
                'expiry_date' => now()->setYear($year)->endOfYear()->format('Y-m-d'),
                'status'      => 'expired',
            ];
        });
    }

    public function pending(): static
    {
        return $this->state(['status' => 'pending']);
    }

    public function forShop(int $shopId): static
    {
        return $this->state(['shop_id' => $shopId]);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function generatePolicyNumber(): string
    {
        return 'POL-' .
            $this->faker->randomElement(['AIICO', 'LWY', 'AXA', 'NEM', 'CST']) .
            '-' . date('Y') .
            '-' . $this->faker->numerify('######');
    }
}
