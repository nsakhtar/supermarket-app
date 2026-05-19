<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    // The model that this factory will create.
    protected $model = Product::class;

    // Define the default state for a Product.
    public function definition(): array
    {
        return [
            // Generate a product name using 3 words.
            'name' => fake()->words(3, true),
            // Generate a product description sentence with 12 words.
            'description' => fake()->sentence(12),
            // Assign a random category ID between 1 and 52.
            'category_id' => rand(1, 52),
            // Generate a random price with 2 decimals between 1 and 100.
            'price' => fake()->randomFloat(2, 1, 100),
        ];
    }
}
