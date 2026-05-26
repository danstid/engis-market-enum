<?php

namespace Database\Seeders;

use App\Models\FeatureFlag;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // 1. Roles & permissions (no model dependencies)
            RolesAndPermissionsSeeder::class,

            // 2. Reference data
            ShopCategorySeeder::class,  // also seeds bill_types

            // 3. Geographic hierarchy
            MarketSeeder::class,
            MarketLineSeeder::class,

            // 4. Enumerators (need users from roles seeder)
            EnumeratorSeeder::class,

            // 5. Shops (need markets, lines, categories, enumerators)
            ShopSeeder::class,

            // 6. Bills (need shops + bill_types)
            BillSeeder::class,

            // 7. Payments (need bills + shops)
            PaymentSeeder::class,

            // 8. Insurance (need shops + bills + payments)
            InsuranceSeeder::class,

            // 9. Feature flags
            FeatureFlagSeeder::class,
        ]);
    }
}
