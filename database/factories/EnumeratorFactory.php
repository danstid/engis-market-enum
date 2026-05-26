<?php

namespace Database\Factories;

use App\Models\Market;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnumeratorFactory extends Factory
{
    private static array $prefixes = [
        '0803', '0806', '0703', '0706', '0813', '0816',
        '0805', '0807', '0705', '0815', '0811', '0817',
    ];

    public function definition(): array
    {
        $marketIds = Market::inRandomOrder()
            ->limit($this->faker->numberBetween(1, 3))
            ->pluck('id')
            ->toArray();

        return [
            'user_id'          => User::factory(),
            'phone'            => $this->faker->randomElement(self::$prefixes) . $this->faker->numerify('#######'),
            'staff_id'         => 'ENU-' . $this->faker->numerify('####'),
            'assigned_markets' => $marketIds,
            'status'           => 'active',
        ];
    }

    public function inactive(): static
    {
        return $this->state(['status' => 'inactive']);
    }

    public function assignedToMarket(int $marketId): static
    {
        return $this->state(['assigned_markets' => [$marketId]]);
    }
}
