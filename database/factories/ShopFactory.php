<?php

namespace Database\Factories;

use App\Models\Enumerator;
use App\Models\Market;
use App\Models\MarketLine;
use App\Models\ShopCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShopFactory extends Factory
{
    // ── Nigerian first/last name pools ─────────────────────────────────────────
    private static array $firstNames = [
        'Chukwuemeka', 'Ngozi', 'Obiora', 'Adaeze', 'Emeka', 'Chioma',
        'Ikechukwu', 'Amaka', 'Chidi', 'Nneka', 'Obinna', 'Ugochi',
        'Kelechi', 'Ifeoma', 'Chinedu', 'Oluchi', 'Nnamdi', 'Chinwe',
        'Uchenna', 'Ebele', 'Ifeanyi', 'Adaora', 'Chukwudi', 'Ogechukwu',
        'Ekene', 'Chidinma', 'Onyeka', 'Nkechi', 'Chukwuebuka', 'Uche',
        'Tochukwu', 'Chiamaka', 'Chizaram', 'Odinaka', 'Somtochukwu',
        'Kenechukwu', 'Chibuike', 'Olisaemeka', 'Chukwubuikem', 'Mmesoma',
    ];

    private static array $lastNames = [
        'Okonkwo', 'Nwosu', 'Eze', 'Obi', 'Chukwu', 'Nwachukwu',
        'Igwe', 'Onuoha', 'Okeke', 'Nwankwo', 'Onyekachi', 'Ugwu',
        'Ani', 'Ogbu', 'Nweze', 'Agu', 'Asogwa', 'Nwobodo',
        'Ezeh', 'Onah', 'Nnaji', 'Ogbodo', 'Nworie', 'Onyia',
        'Eneh', 'Nwankpa', 'Okafor', 'Nwofor', 'Ezugwu', 'Ugwuanyi',
        'Onyekwere', 'Nwachukwu', 'Mbah', 'Nweke', 'Eze', 'Ogbu',
    ];

    private static array $businessSuffixes = [
        'Enterprises', 'Stores', 'Traders', 'Ventures', 'Global',
        'Nigeria Ltd', 'Supplies', 'Distributors', 'Merchants', 'Trading Co.',
    ];

    // ── Enugu bounding box ─────────────────────────────────────────────────────
    private const LAT_MIN = 6.40;
    private const LAT_MAX = 6.60;
    private const LNG_MIN = 7.40;
    private const LNG_MAX = 7.60;

    public function definition(): array
    {
        $firstName  = $this->faker->randomElement(self::$firstNames);
        $lastName   = $this->faker->randomElement(self::$lastNames);
        $ownerName  = "{$firstName} {$lastName}";
        $phone      = $this->generateNigerianPhone();
        $lat        = $this->faker->randomFloat(6, self::LAT_MIN, self::LAT_MAX);
        $lng        = $this->faker->randomFloat(6, self::LNG_MIN, self::LNG_MAX);
        $length     = $this->faker->randomFloat(1, 3.0, 10.0);
        $width      = $this->faker->randomFloat(1, 3.0, 10.0);

        return [
            'shop_number'       => $this->generateShopNumber(),
            'market_id'         => Market::inRandomOrder()->value('id') ?? Market::factory(),
            'market_line_id'    => MarketLine::inRandomOrder()->value('id') ?? MarketLine::factory(),
            'shop_category_id'  => ShopCategory::inRandomOrder()->value('id') ?? ShopCategory::factory(),
            'owner_name'        => $ownerName,
            'owner_phone'       => $phone,
            'owner_email'       => $this->faker->optional(0.6)->safeEmail(),
            'owner_nin'         => $this->faker->optional(0.7)->numerify('###########'),
            'business_name'     => $this->faker->optional(0.75)->randomElement([
                "{$lastName} {$this->faker->randomElement(self::$businessSuffixes)}",
                "{$firstName} {$this->faker->randomElement(self::$businessSuffixes)}",
            ]),
            'dimensions_length' => $length,
            'dimensions_width'  => $width,
            'qr_code_string'    => Str::uuid()->toString(),
            'enumeration_date'  => $this->faker->dateTimeBetween('-2 years', 'now')->format('Y-m-d'),
            'enumerator_id'     => Enumerator::inRandomOrder()->value('id'),
            'status'            => $this->weightedRandom(
                ['active', 'inactive', 'closed'],
                [85, 10, 5]
            ),
            // geometry inserted via afterCreating
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(function ($shop) {
            $lat = $this->faker->randomFloat(6, self::LAT_MIN, self::LAT_MAX);
            $lng = $this->faker->randomFloat(6, self::LNG_MIN, self::LNG_MAX);

            DB::statement(
                sprintf("UPDATE shops SET geometry = ST_GeomFromText('POINT(%s %s)', 4326) WHERE id = %d", $lng, $lat, $shop->id)
            );
        });
    }

    // ── Named states ───────────────────────────────────────────────────────────

    public function active(): static
    {
        return $this->state(['status' => 'active']);
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }

    public function closed(): static
    {
        return $this->state(['status' => 'closed']);
    }

    public function inMarket(int $marketId): static
    {
        return $this->state(function () use ($marketId) {
            $lineId = MarketLine::where('market_id', $marketId)->inRandomOrder()->value('id');

            return [
                'market_id'      => $marketId,
                'market_line_id' => $lineId,
            ];
        });
    }

    public function withCategory(int $categoryId): static
    {
        return $this->state(['shop_category_id' => $categoryId]);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    private function weightedRandom(array $items, array $weights): string
    {
        $total      = array_sum($weights);
        $rand       = mt_rand(1, $total);
        $cumulative = 0;

        foreach ($items as $i => $item) {
            $cumulative += $weights[$i];
            if ($rand <= $cumulative) {
                return $item;
            }
        }

        return $items[0];
    }

    private function generateShopNumber(): string
    {
        return strtoupper(
            $this->faker->randomElement(['SHP', 'STL', 'UNT']) .
            '-' .
            $this->faker->numerify('####') .
            '-' .
            $this->faker->lexify('??')
        );
    }

    private function generateNigerianPhone(): string
    {
        $prefixes = [
            '0803', '0806', '0703', '0706', '0813', '0816', '0810', '0814',
            '0805', '0807', '0705', '0815', '0811', '0817', '0818', '0909',
            '0802', '0808', '0812', '0701', '0708', '0902', '0903', '0904',
        ];

        return $this->faker->randomElement($prefixes) . $this->faker->numerify('#######');
    }
}
