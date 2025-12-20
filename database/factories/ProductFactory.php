<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $products = [
            'Ordinateur Portable',
            'Smartphone',
            'Tablette',
            'Écouteurs',
            'Souris',
            'Clavier',
            'Moniteur',
            'Webcam',
            'Micro',
            'Enceinte Bluetooth',
        ];

        return [
            'name' => fake()->unique()->randomElement($products) . ' ' . fake()->company(),
            'price' => fake()->randomFloat(2, 10, 5000),
            'category_id' => Category::factory(),
            'description' => fake()->paragraph(),
        ];
    }
}
