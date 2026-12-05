<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Rental;
use App\Models\Car;
use App\Models\User;
use Carbon\Carbon;

class RentalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get some cars and users to work with
        $cars = Car::all();
        $customers = User::where('role_id', 3)->get(); // Assuming role_id 3 is for customers

        if ($cars->isEmpty() || $customers->isEmpty()) {
            $this->command->info('Please seed cars and users first!');
            return;
        }

        // Create rentals over the last 90 days
        $startDate = Carbon::now()->subDays(90);
        $endDate = Carbon::now();

        // Create 50 rentals
        for ($i = 0; $i < 50; $i++) {
            $car = $cars->random();
            $customer = $customers->random();
            
            // Random start date between 90 days ago and now
            $rentalStart = Carbon::createFromTimestamp(
                rand($startDate->timestamp, $endDate->timestamp)
            );
            
            // Random duration between 1 and 14 days
            $duration = rand(1, 14);
            $rentalEnd = $rentalStart->copy()->addDays($duration);

            // Create the rental
            Rental::create([
                'car_id' => $car->id,
                'user_id' => $customer->id,
                'start_date' => $rentalStart,
                'end_date' => $rentalEnd,
                'pickup_location' => 'Main Office',
                'dropoff_location' => 'Main Office',
                'total_amount' => $car->daily_rate * $duration,
                'source' => 'manual',
                'total_days' => $duration,
                'status' => $rentalEnd->isPast() ? 'completed' : 'active',
                'created_at' => $rentalStart,
                'updated_at' => $rentalStart
            ]);
        }
    }
}
