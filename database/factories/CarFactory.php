<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition()
    {
        $brands = ['Toyota', 'Honda', 'Ford', 'BMW', 'Mercedes-Benz', 'Audi', 'Volkswagen', 'Hyundai', 'Kia'];
        $brand = $this->faker->randomElement($brands);
        
        $models = [
            'Toyota' => ['Corolla', 'Camry', 'RAV4', 'Highlander'],
            'Honda' => ['Civic', 'Accord', 'CR-V', 'Pilot'],
            'Ford' => ['Focus', 'Fusion', 'Escape', 'Explorer'],
            'BMW' => ['3 Series', '5 Series', 'X3', 'X5'],
            'Mercedes-Benz' => ['C-Class', 'E-Class', 'GLC', 'GLE'],
            'Audi' => ['A4', 'A6', 'Q5', 'Q7'],
            'Volkswagen' => ['Golf', 'Passat', 'Tiguan', 'Atlas'],
            'Hyundai' => ['Elantra', 'Sonata', 'Tucson', 'Santa Fe'],
            'Kia' => ['Forte', 'K5', 'Sportage', 'Telluride']
        ];

        return [
            'brand' => $brand,
            'model' => $this->faker->randomElement($models[$brand]),
            'description' => $this->faker->sentence,
            'license_plate' => strtoupper($this->faker->bothify('???###')),
            'color' => $this->faker->colorName,
            'transmission' => $this->faker->randomElement(['manual', 'automatic']),
            'fuel_type' => $this->faker->randomElement(['petrol', 'diesel', 'hybrid', 'electric']),
            'status' => 'available',
            'category_id' => Category::factory(),
            'year' => $this->faker->numberBetween(2018, 2024),
            'mileage' => $this->faker->numberBetween(1000, 80000),
            'daily_rate' => $this->faker->numberBetween(50, 200),
            'slug' => Str::slug($brand . ' ' . $this->faker->randomElement($models[$brand]) . ' ' . $this->faker->numberBetween(2018, 2024)),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }

    public function available()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'available'
            ];
        });
    }

    public function rented()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'rented'
            ];
        });
    }

    public function maintenance()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'maintenance'
            ];
        });
    }
} 