<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'description' => $this->faker->sentence(),
            'license_plate' => $this->faker->unique()->regexify('[A-Z]{3}[0-9]{3}'),
            'status' => 'available',
            'category_id' => Category::factory(),
            'year' => $this->faker->numberBetween(2018, 2024),
            'mileage' => $this->faker->numberBetween(0, 100000),
        ];
    }
} 