<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CourierFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code' => 'KUR-' . fake()->unique()->numerify('#####'),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '08' . fake()->unique()->numerify('##########'),
            'vehicle_type' => fake()->randomElement(['motorcycle', 'car', 'van', 'truck']),
            'license_plate' => strtoupper(fake()->bothify('B #### ???')),
            'level' => fake()->numberBetween(1, 5),
            'is_active' => true,
            'registered_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
