<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<\App\Models\Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => ucfirst(fake()->unique()->words(3, true)),
            'price' => fake()->randomFloat(2, 1, 500),
            'quantity' => fake()->numberBetween(20, 200),
            'min_stock' => 10,
            'category_id' => Category::factory(),
            'description' => fake()->sentence(),
        ];
    }
}
