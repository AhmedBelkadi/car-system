<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Maintenance;
use App\Models\Car;
use Carbon\Carbon;

class MaintenanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cars = Car::all();

        if ($cars->isEmpty()) {
            $this->command->info('Please seed cars first!');
            return;
        }

        $maintenanceTypes = [
            'Oil Change',
            'Tire Rotation',
            'Brake Service',
            'Air Filter Replacement',
            'Battery Replacement',
            'General Inspection',
            'Engine Tune-up',
            'Transmission Service'
        ];

        // Create maintenance records over the last 180 days
        $startDate = Carbon::now()->subDays(180);
        $endDate = Carbon::now();

        // Create 30 maintenance records
        for ($i = 0; $i < 30; $i++) {
            $car = $cars->random();
            
            // Random start date between 180 days ago and now
            $maintenanceStart = Carbon::createFromTimestamp(
                rand($startDate->timestamp, $endDate->timestamp)
            );
            
            // Random duration between 1 and 5 days
            $duration = rand(1, 5);
            $maintenanceEnd = $maintenanceStart->copy()->addDays($duration);

            // Create the maintenance record
            Maintenance::create([
                'car_id' => $car->id,
                'type' => $maintenanceTypes[array_rand($maintenanceTypes)],
                'description' => 'Scheduled maintenance - ' . $maintenanceTypes[array_rand($maintenanceTypes)],
                'start_date' => $maintenanceStart,
                'end_date' => $maintenanceEnd,
                'cost' => rand(50, 1000),
                'status' => $maintenanceEnd->isPast() ? 'completed' : 'in-progress',
                'created_at' => $maintenanceStart,
                'updated_at' => $maintenanceStart
            ]);

            // Update car status if maintenance is in progress
            if (!$maintenanceEnd->isPast()) {
                $car->update(['status' => 'maintenance']);
            }
        }
    }
}
