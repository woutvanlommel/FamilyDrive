<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Household;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_id' => Household::factory(),
            'brand' => fake()->randomElement(['Toyota', 'Honda', 'Ford', 'BMW', 'Mercedes', 'Audi', 'Volkswagen']),
            'model' => fake()->word(),
            'license_plate' => strtoupper(fake()->lexify('??-??-??')),
            'seats' => fake()->numberBetween(2, 9),
        ];
    }
}
