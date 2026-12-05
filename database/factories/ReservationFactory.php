<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\User;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition()
    {
        $startDate = Carbon::now()->addDays(rand(1, 30));
        $endDate = $startDate->copy()->addDays(rand(1, 7));
        
        $car = Car::factory()->create();
        
        return [
            'user_id' => User::factory(),
            'car_id' => $car->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'pickup_location' => 'Main Office',
            'return_location' => 'Main Office',
            'total_amount' => $car->daily_rate * $startDate->diffInDays($endDate),
            'status' => $this->faker->randomElement(['pending', 'confirmed', 'cancelled', 'completed']),
            'created_at' => now(),
            'updated_at' => now()
        ];
    }

    public function pending()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'pending'
            ];
        });
    }

    public function confirmed()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'confirmed'
            ];
        });
    }

    public function cancelled()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'cancelled'
            ];
        });
    }

    public function completed()
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'completed'
            ];
        });
    }
} 