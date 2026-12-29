<?php

namespace Database\Factories;

use App\Models\Mechanic;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Mechanic> */
class MechanicFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'specialty' => fake()->randomElement(['Mesin & Injeksi', 'Kelistrikan & ECU', 'Suspensi & Rem', 'CVT & Transmisi']),
            'phone' => '0812'.fake()->numerify('########'),
            'is_active' => true,
        ];
    }
}
