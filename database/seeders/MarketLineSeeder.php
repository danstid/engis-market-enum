<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketLineSeeder extends Seeder
{
    /**
     * Line counts per market (keyed by market code).
     * Each line gets a slight coordinate offset from the market centre.
     */
    private array $lineCounts = [
        'OGM' => 20,
        'KNY' => 15,
        'NWM' => 18,
        'GRK' => 10,
        'ABK' => 12,
    ];

    // Line name labels — cycles through A-Z then AA, AB, etc.
    private static function lineLabel(int $index): string
    {
        $letters = range('A', 'Z');
        if ($index < 26) {
            return $letters[$index];
        }
        return $letters[(int) floor($index / 26) - 1] . $letters[$index % 26];
    }

    public function run(): void
    {
        $markets = DB::table('markets')
            ->select(['id', 'code', 'lga'])
            ->get()
            ->keyBy('code');

        // Approximate centre coordinates per market (same as MarketSeeder)
        $centres = [
            'OGM' => ['lat' => 6.4541, 'lng' => 7.5248],
            'KNY' => ['lat' => 6.4612, 'lng' => 7.5189],
            'NWM' => ['lat' => 6.4398, 'lng' => 7.5301],
            'GRK' => ['lat' => 6.5823, 'lng' => 7.4912],
            'ABK' => ['lat' => 6.4789, 'lng' => 7.5634],
        ];

        $totalLines = 0;

        foreach ($this->lineCounts as $code => $count) {
            $market = $markets[$code] ?? null;
            if (! $market) {
                continue;
            }

            $centre = $centres[$code];

            for ($i = 0; $i < $count; $i++) {
                $label = self::lineLabel($i);

                // Offset each line slightly (~50-200m) from market centre
                $latOffset = (($i + 1) * 0.0008) * (($i % 2 === 0) ? 1 : -1);
                $lngOffset = (($i + 1) * 0.0006) * (($i % 3 === 0) ? 1 : -1);
                $lat = round($centre['lat'] + $latOffset, 6);
                $lng = round($centre['lng'] + $lngOffset, 6);

                $lineId = DB::table('market_lines')->insertGetId([
                    'market_id'   => $market->id,
                    'name'        => "Line {$label}",
                    'code'        => "{$code}-L{$label}",
                    'line_number' => $i + 1,
                    'description' => "Line {$label} of {$market->code} market",
                    'status'      => 'active',
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                // MySQL 8 spatial: store line centroid as a Point
                DB::statement(
                    sprintf("UPDATE market_lines SET geometry = ST_GeomFromText('POINT(%s %s)', 4326) WHERE id = %d", $lng, $lat, $lineId)
                );

                $totalLines++;
            }
        }

        $this->command->info("✓ {$totalLines} market lines seeded with PostGIS geometry.");
    }
}
