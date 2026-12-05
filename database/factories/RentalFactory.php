<?php

namespace Database\Factories;

use App\Models\Rental;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class RentalFactory extends Factory
{
    protected $model = Rental::class;

    public function definition()
    {
        $startDate = Carbon::now()->subDays(rand(1, 60));
        $endDate = $startDate->copy()->addDays(rand(1, 14));
        
        return [
            'user_id' => User::factory(),
            'car_id' => Car::factory(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_days' => $startDate->diffInDays($endDate),
            'status' => $this->faker->randomElement(['pending', 'active', 'completed', 'cancelled']),
            'created_at' => $startDate,
            'updated_at' => $startDate,
        ];
    }

    /**
     * Indicate that the rental is completed.
     */
    public function completed()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'completed',
            ];
        });
    }

    /**
     * Indicate that the rental is active.
     */
    public function active()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'active',
            ];
        });
    }

    /**
     * Indicate that the rental is pending.
     */
    public function pending()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'pending',
            ];
        });
    }
} 