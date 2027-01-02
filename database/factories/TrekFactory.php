<?php

namespace Database\Factories;

use App\Models\Region;
use App\Models\Trek;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trek>
 */
class TrekFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state(['role' => 'agency']),
            'region_id' => Region::factory(),
            'title' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'difficulty' => 'moderate',
            'days' => 10,
            'price' => 85000,
        ];
    }
}
