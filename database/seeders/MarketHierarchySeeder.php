<?php

namespace Database\Seeders;

use App\Models\Market;
use App\Models\MarketLine;
use App\Models\Stall;
use App\Services\QrCodeGenerationService;
use App\Services\StallNumberGeneratorService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketHierarchySeeder extends Seeder
{
    private array $lgas = [
        'Enugu North' => ['zone' => 'North', 'lat' => 6.4541, 'lng' => 7.5248],
        'Enugu South' => ['zone' => 'South', 'lat' => 6.3800, 'lng' => 7.4900],
        'Nsukka'      => ['zone' => 'North', 'lat' => 6.8567, 'lng' => 7.3958],
        'Udi'         => ['zone' => 'West',  'lat' => 6.3167, 'lng' => 7.3833],
        'Awgu'        => ['zone' => 'South', 'lat' => 6.0667, 'lng' => 7.4833],
    ];

    private array $marketNames = [
        'Enugu North' => ['Ogbete Main Market', 'Coal Camp Market', 'Abakpa Market'],
        'Enugu South' => ['Artisan Market', 'Garki Market', 'New Haven Market'],
        'Nsukka'      => ['Nsukka Central Market', 'Eke Nsukka Market', 'Orba Market'],
        'Udi'         => ['Udi Main Market', 'Agbani Market', 'Oji River Market'],
        'Awgu'        => ['Awgu Central Market', 'Ihe Market', 'Mmaku Market'],
    ];

    private array $lineNames = ['Line A', 'Line B', 'Line C', 'Block 1', 'Block 2', 'Block 3', 'Section D', 'Section E'];

    private array $categories = ['textiles', 'electronics', 'food', 'hardware', 'cosmetics', 'clothing', 'provisions', 'spare_parts'];

    private array $nigerianNames = [
        'Chukwuemeka Obi', 'Ngozi Eze', 'Ifeanyi Nwosu', 'Adaeze Okeke',
        'Emeka Ugwu', 'Chioma Ani', 'Obiora Nwachukwu', 'Amaka Onuoha',
        'Ikechukwu Eze', 'Nneka Okafor', 'Chidi Nwankwo', 'Uche Ogbu',
        'Kelechi Nnaji', 'Ifeoma Asogwa', 'Chukwudi Agu', 'Oluchi Nweze',
    ];

    public function run(): void
    {
        $qrService     = app(QrCodeGenerationService::class);
        $numberService = app(StallNumberGeneratorService::class);

        foreach ($this->lgas as $lga => $coords) {
            $markets = $this->marketNames[$lga];

            foreach ($markets as $idx => $marketName) {
                $code = strtoupper(substr(preg_replace('/[^A-Z]/', '', strtoupper($lga)), 0, 3))
                    . '-' . str_pad($idx + 1, 3, '0', STR_PAD_LEFT);

                $market = Market::create([
                    'name'                  => $marketName,
                    'code'                  => $code,
                    'lga'                   => $lga,
                    'zone'                  => $coords['zone'],
                    'address'               => "{$marketName}, {$lga}, Enugu State",
                    'status'                => 'active',
                    'estimated_stall_count' => rand(50, 200),
                    'enumerated_stall_count'=> 0,
                ]);

                // Set geometry
                DB::statement(
                    "UPDATE markets SET geometry = ST_GeomFromText('POINT(? ?)', 4326) WHERE id = ?",
                    [$coords['lng'] + (rand(-50, 50) / 1000), $coords['lat'] + (rand(-50, 50) / 1000), $market->id]
                );

                // Create 5–8 lines per market
                $lineCount = rand(5, 8);
                for ($l = 0; $l < $lineCount; $l++) {
                    $lineName = $this->lineNames[$l % count($this->lineNames)];
                    $lineCode = chr(65 + $l); // A, B, C...
                    $capacity = rand(10, 40);

                    $line = MarketLine::create([
                        'market_id'            => $market->id,
                        'name'                 => $lineName,
                        'code'                 => $lineCode,
                        'line_number'          => $l + 1,
                        'stall_count_capacity' => $capacity,
                        'current_stall_count'  => 0,
                        'category_tags'        => array_slice($this->categories, rand(0, 4), rand(1, 3)),
                        'status'               => 'active',
                    ]);

                    // Create 20–40 stalls per line
                    $stallCount = rand(20, min(40, $capacity));
                    for ($s = 0; $s < $stallCount; $s++) {
                        $number = $numberService->generate($line);
                        $status = $this->randomStatus();
                        $name   = $this->nigerianNames[array_rand($this->nigerianNames)];

                        $stall = Stall::create([
                            'market_id'          => $market->id,
                            'market_line_id'     => $line->id,
                            'stall_number'       => $number,
                            'gps_lat'            => $coords['lat'] + (rand(-100, 100) / 10000),
                            'gps_lng'            => $coords['lng'] + (rand(-100, 100) / 10000),
                            'dimensions_length'  => rand(2, 8),
                            'dimensions_width'   => rand(2, 6),
                            'business_category'  => $this->categories[array_rand($this->categories)],
                            'rent_tier'          => ['standard', 'premium', 'corner'][rand(0, 2)],
                            'annual_rent_amount' => rand(50000, 300000),
                            'lessee_name'        => $status === 'active' ? $name : null,
                            'lessee_phone'       => $status === 'active' ? '+234' . rand(7000000000, 9099999999) : null,
                            'operational_status' => $status,
                            'verification_status'=> ['pending', 'approved', 'approved', 'approved'][rand(0, 3)],
                            'enumerated_at'      => now()->subDays(rand(1, 90)),
                        ]);

                        $stall->load('market');
                        $stall->update(['qr_code_string' => $qrService->generate($stall)]);
                        $line->increment('current_stall_count');
                    }

                    $market->increment('enumerated_stall_count', $stallCount);
                }
            }
        }
    }

    private function randomStatus(): string
    {
        $statuses = ['active', 'active', 'active', 'vacant', 'vacant', 'under_renovation', 'closed'];
        return $statuses[array_rand($statuses)];
    }
}
