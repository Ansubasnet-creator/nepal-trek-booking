<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Region>
 */
class RegionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->city(),
            'description' => fake()->sentence(),
            'main_stop' => 'Base camp',
            'altitude' => fake()->numberBetween(3000, 5500),
            'min_days' => 7,
            'max_days' => 10,
        ];
    }
}
