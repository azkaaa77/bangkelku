<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = ucwords(fake()->unique()->words(3, true));

        return [
            'category_id' => Category::factory(),
            'sku' => strtoupper(fake()->unique()->bothify('SP-####-??')),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 999),
            'brand' => fake()->randomElement(['Motul', 'Brembo', 'NGK', 'DID', 'Pirelli', 'Yamaha Genuine']),
            'description' => fake()->sentence(12),
            'price' => fake()->numberBetween(35, 950) * 1000,
            'stock' => fake()->numberBetween(5, 40),
            'min_stock' => 5,
            'image_path' => null,
            'is_active' => true,
        ];
    }
}
