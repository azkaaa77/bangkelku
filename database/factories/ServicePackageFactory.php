<?php

namespace Database\Factories;

use App\Models\ServicePackage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<ServicePackage> */
class ServicePackageFactory extends Factory
{
    public function definition(): array
    {
        $name = ucwords(fake()->unique()->words(2, true)).' Service';

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(10, 99),
            'description' => fake()->sentence(14),
            'price' => fake()->numberBetween(50, 450) * 1000,
            'estimated_minutes' => fake()->randomElement([30, 45, 60, 90, 120]),
            'image_path' => null,
            'is_active' => true,
        ];
    }
}
