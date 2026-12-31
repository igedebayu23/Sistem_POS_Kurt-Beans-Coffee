<?php

namespace Database\Factories;

use App\Models\Ingredient;
use App\Models\StockAdjustment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockAdjustment>
 */
class StockAdjustmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ingredient_id' => Ingredient::factory(),
            'type' => fake()->randomElement(['waste', 'sales_use', 'internal_use']),
            'quantity' => fake()->randomFloat(2, 0.01, 100),
            'notes' => fake()->optional()->sentence(),
            'adjusted_at' => today()->toDateString(),
        ];
    }
}
