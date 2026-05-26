<?php

namespace Database\Seeders;

use App\Models\Enumerator;
use App\Models\Market;
use App\Models\Shop;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    /**
     * Shop distribution across markets (totals 500).
     */
    private array $distribution = [
        'OGM' => 150, // Ogbete — largest market
        'KNY' => 100, // Kenyatta
        'NWM' => 120, // New Market
        'GRK' => 70,  // Garki
        'ABK' => 60,  // Abakpa
    ];

    public function run(): void
    {
        $markets = Market::with('lines')->get()->keyBy('code');

        // Ensure at least one enumerator exists
        if (Enumerator::count() === 0) {
            Enumerator::factory()->count(10)->create();
        }

        $total = 0;

        foreach ($this->distribution as $code => $count) {
            $market = $markets[$code] ?? null;

            if (! $market || $market->lines->isEmpty()) {
                $this->command->warn("Skipping {$code}: market or lines not found.");
                continue;
            }

            Shop::factory()
                ->count($count)
                ->inMarket($market->id)
                ->create();

            $total += $count;
            $this->command->info("  ✓ {$count} shops created for {$market->name}");
        }

        $this->command->info("✓ {$total} total shops seeded.");
    }
}
