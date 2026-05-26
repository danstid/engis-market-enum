<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShopCategorySeeder extends Seeder
{
    private array $categories = [
        [
            'name'                   => 'Foodstuff',
            'code'                   => 'FOOD',
            'description'            => 'Grains, cereals, dried foods, and general foodstuff traders',
            'base_rent_amount'       => 50000.00,
            'base_insurance_amount'  => 8000.00,
        ],
        [
            'name'                   => 'Textiles',
            'code'                   => 'TEXT',
            'description'            => 'Fabrics, clothing materials, and textile merchants',
            'base_rent_amount'       => 75000.00,
            'base_insurance_amount'  => 12000.00,
        ],
        [
            'name'                   => 'Electronics',
            'code'                   => 'ELEC',
            'description'            => 'Electronic devices, gadgets, and accessories',
            'base_rent_amount'       => 100000.00,
            'base_insurance_amount'  => 20000.00,
        ],
        [
            'name'                   => 'Pharmaceuticals',
            'code'                   => 'PHRM',
            'description'            => 'Drugs, medical supplies, and pharmaceutical products',
            'base_rent_amount'       => 80000.00,
            'base_insurance_amount'  => 15000.00,
        ],
        [
            'name'                   => 'Provisions',
            'code'                   => 'PROV',
            'description'            => 'Packaged foods, beverages, and household provisions',
            'base_rent_amount'       => 60000.00,
            'base_insurance_amount'  => 10000.00,
        ],
        [
            'name'                   => 'Spare Parts',
            'code'                   => 'SPAR',
            'description'            => 'Auto parts, machinery spares, and mechanical components',
            'base_rent_amount'       => 70000.00,
            'base_insurance_amount'  => 12000.00,
        ],
        [
            'name'                   => 'Cosmetics',
            'code'                   => 'COSM',
            'description'            => 'Beauty products, toiletries, and personal care items',
            'base_rent_amount'       => 65000.00,
            'base_insurance_amount'  => 10000.00,
        ],
        [
            'name'                   => 'Vegetables & Perishables',
            'code'                   => 'VEGE',
            'description'            => 'Fresh vegetables, fruits, and perishable food items',
            'base_rent_amount'       => 30000.00,
            'base_insurance_amount'  => 5000.00,
        ],
    ];

    /**
     * Bill type formulas per category.
     * Formula: base = category rent, fixed_addition = insurance amount.
     */
    public function run(): void
    {
        foreach ($this->categories as $category) {
            $categoryId = DB::table('shop_categories')->insertGetId([
                'name'                  => $category['name'],
                'code'                  => $category['code'],
                'description'           => $category['description'],
                'base_rent_amount'      => $category['base_rent_amount'],
                'base_insurance_amount' => $category['base_insurance_amount'],
                'status'                => 'active',
                'created_at'            => now(),
                'updated_at'            => now(),
            ]);

            // Create corresponding bill types for Land Rent and Insurance
            DB::table('bill_types')->insert([
                [
                    'name'        => "{$category['name']} - Land Rent",
                    'code'        => "{$category['code']}_RENT",
                    'description' => "Annual land rent for {$category['name']} shops",
                    'formula'     => json_encode([
                        'base'           => $category['base_rent_amount'],
                        'multipliers'    => [],
                        'fixed_addition' => 0,
                    ]),
                    'frequency'   => 'annual',
                    'status'      => 'active',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
                [
                    'name'        => "{$category['name']} - Insurance",
                    'code'        => "{$category['code']}_INS",
                    'description' => "Annual insurance premium for {$category['name']} shops",
                    'formula'     => json_encode([
                        'base'           => $category['base_insurance_amount'],
                        'multipliers'    => [],
                        'fixed_addition' => 0,
                    ]),
                    'frequency'   => 'annual',
                    'status'      => 'active',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
            ]);
        }

        $this->command->info('✓ ' . count($this->categories) . ' shop categories and bill types seeded.');
    }
}
