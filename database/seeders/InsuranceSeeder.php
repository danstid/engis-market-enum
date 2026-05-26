<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\InsuranceRecord;
use App\Models\Payment;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class InsuranceSeeder extends Seeder
{
    private const COVERAGE_RATIO = 0.60; // 60% of shops get insurance records
    private const ACTIVE_RATIO   = 0.70; // 70% of those are active, 30% expired

    public function run(): void
    {
        $shops = Shop::active()->get();
        $total = $shops->count();

        $coveredCount = (int) round($total * self::COVERAGE_RATIO);
        $coveredShops = $shops->random($coveredCount);

        $activeCount  = (int) round($coveredCount * self::ACTIVE_RATIO);
        $expiredCount = $coveredCount - $activeCount;

        $activeShops  = $coveredShops->take($activeCount);
        $expiredShops = $coveredShops->skip($activeCount);

        $created = 0;

        // ── Active records (2026) ──────────────────────────────────────────────
        foreach ($activeShops as $shop) {
            $bill    = Bill::where('shop_id', $shop->id)->inRandomOrder()->first();
            $payment = Payment::where('shop_id', $shop->id)
                ->where('status', 'completed')
                ->first();

            InsuranceRecord::factory()
                ->active()
                ->forShop($shop->id)
                ->create([
                    'bill_id'    => $bill?->id,
                    'payment_id' => $payment?->id,
                ]);

            $created++;
        }

        // ── Expired records (2023-2025) ────────────────────────────────────────
        foreach ($expiredShops as $shop) {
            $bill = Bill::where('shop_id', $shop->id)->inRandomOrder()->first();

            InsuranceRecord::factory()
                ->expired()
                ->forShop($shop->id)
                ->create([
                    'bill_id'    => $bill?->id,
                    'payment_id' => null,
                ]);

            $created++;
        }

        $this->command->info(
            "✓ {$created} insurance records seeded " .
            "({$activeCount} active, {$expiredCount} expired) " .
            "covering {$coveredCount}/{$total} shops (" . round(self::COVERAGE_RATIO * 100) . "%)."
        );
    }
}
