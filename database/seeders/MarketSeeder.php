<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarketSeeder extends Seeder
{
    /**
     * Real Enugu State markets with accurate coordinates.
     * Geometry inserted via raw PostGIS statement after row creation.
     */
    private array $markets = [
        [
            'name'      => 'Ogbete Main Market',
            'code'      => 'OGM',
            'lga'       => 'Enugu North',
            'address'   => 'Ogbete, Enugu, Enugu State',
            'lat'       => 6.4541,
            'lng'       => 7.5248,
            'status'    => 'active',
        ],
        [
            'name'      => 'Kenyatta Market',
            'code'      => 'KNY',
            'lga'       => 'Enugu North',
            'address'   => 'Kenyatta Street, Enugu, Enugu State',
            'lat'       => 6.4612,
            'lng'       => 7.5189,
            'status'    => 'active',
        ],
        [
            'name'      => 'New Market',
            'code'      => 'NWM',
            'lga'       => 'Enugu South',
            'address'   => 'New Market Road, Enugu, Enugu State',
            'lat'       => 6.4398,
            'lng'       => 7.5301,
            'status'    => 'active',
        ],
        [
            'name'      => 'Garki Market',
            'code'      => 'GRK',
            'lga'       => 'Igbo-Eze North',
            'address'   => 'Garki, Enugu State',
            'lat'       => 6.5823,
            'lng'       => 7.4912,
            'status'    => 'active',
        ],
        [
            'name'      => 'Abakpa Market',
            'code'      => 'ABK',
            'lga'       => 'Enugu East',
            'address'   => 'Abakpa Nike, Enugu, Enugu State',
            'lat'       => 6.4789,
            'lng'       => 7.5634,
            'status'    => 'active',
        ],
    ];

    public function run(): void
    {
        foreach ($this->markets as $data) {
            $lat = $data['lat'];
            $lng = $data['lng'];

            // Insert base row
            $id = DB::table('markets')->insertGetId([
                'name'       => $data['name'],
                'code'       => $data['code'],
                'lga'        => $data['lga'],
                'address'    => $data['address'],
                'status'     => $data['status'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Set MySQL 8 spatial geometry
            DB::statement(
                sprintf("UPDATE markets SET geometry = ST_GeomFromText('POINT(%s %s)', 4326) WHERE id = %d", $lng, $lat, $id)
            );
        }

        $this->command->info('✓ 5 markets seeded with PostGIS geometry.');
    }
}
