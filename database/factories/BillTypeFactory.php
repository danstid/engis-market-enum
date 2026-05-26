<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BillTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'        => $this->faker->randomElement(['Land Rent', 'Insurance', 'Levy', 'Development Fee']),
            'code'        => strtoupper($this->faker->unique()->lexify('??_????')),
            'description' => $this->faker->sentence(),
            'formula'     => [
                'base'           => $this->faker->randomFloat(2, 10000, 80000),
                'multipliers'    => [],
                'fixed_addition' => 0,
            ],
            'frequency' => $this->faker->randomElement(['annual', 'quarterly', 'monthly']),
            'status'    => 'active',
        ];
    }
}
