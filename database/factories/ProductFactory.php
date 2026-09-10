<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(50000, 9000000),
            'stock' => fake()->numberBetween(0, 50),
            'url' => fake()->imageUrl(800, 800, 'technics'),
            'rating' => fake()->randomFloat(1, 1, 5),
            // Toma al azar una categoria de las que ya existen en la tabla.
            'category_id' => Category::inRandomOrder()->value('id'),
        ];
    }
}
