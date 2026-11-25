<?php

namespace Database\Factories;

use App\Enums\FiscalizationType;
use App\Models\Fiscalization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Fiscalization>
 */
class FiscalizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'amount' => fake()->randomFloat(2, 1, 100_000),
            'type' => fake()->randomElement(FiscalizationType::cases()),
            'date' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
