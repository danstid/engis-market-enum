<?php

namespace Database\Seeders;

use App\Models\Enumerator;
use App\Models\Market;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EnumeratorSeeder extends Seeder
{
    public function run(): void
    {
        $marketIds = Market::pluck('id')->toArray();

        for ($i = 1; $i <= 10; $i++) {
            // Create a user account for each enumerator
            $user = User::firstOrCreate(
                ['email' => "enumerator{$i}@imerms.gov.ng"],
                [
                    'name'     => "Field Enumerator {$i}",
                    'password' => Hash::make('Enum@1234'),
                ]
            );

            if (Role::where('name', 'enumerator')->exists()) {
                $user->assignRole('enumerator');
            }

            // Assign 1-3 random markets
            $assigned = collect($marketIds)->shuffle()->take(rand(1, 3))->values()->toArray();

            Enumerator::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'phone'            => '0' . rand(7, 9) . rand(0, 1) . rand(1000000, 9999999),
                    'staff_id'         => 'ENU-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                    'assigned_markets' => $assigned,
                    'status'           => 'active',
                ]
            );
        }

        $this->command->info('✓ 10 enumerators seeded.');
    }
}
