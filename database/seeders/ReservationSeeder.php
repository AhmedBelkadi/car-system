<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reservation;
use App\Models\Car;
use App\Models\User;
use Carbon\Carbon;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = Car::where('status', 'available')->get();
        $customers = User::where('role_id', 3)->get(); // Assuming role_id 3 is for customers

        if ($cars->isEmpty() || $customers->isEmpty()) {
            $this->command->info('Please seed cars and users first!');
            return;
        }

        // Create reservations for the next 30 days
        $startDate = Carbon::now();
        $endDate = Carbon::now()->addDays(30);

        // Create 20 reservations
        for ($i = 0; $i < 20; $i++) {
            $car = $cars->random();
            $customer = $customers->random();
            
            // Random start date between now and 30 days from now
            $reservationStart = Carbon::createFromTimestamp(
                rand($startDate->timestamp, $endDate->timestamp)
            );
            
            // Random duration between 1 and 7 days
            $duration = rand(1, 7);
            $reservationEnd = $reservationStart->copy()->addDays($duration);

            // Create the reservation
            Reservation::create([
                'car_id' => $car->id,
                'user_id' => $customer->id,
                'start_date' => $reservationStart,
                'end_date' => $reservationEnd,
                'pickup_location' => 'Main Office',
                'dropoff_location' => 'Main Office',
                'status' => 'pending',
                'total_amount' => $car->daily_rate * $duration,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
