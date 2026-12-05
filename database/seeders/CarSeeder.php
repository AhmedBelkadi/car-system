<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get category IDs
        $economyCategory = Category::where('name', 'Economy')->first();
        $suvCategory = Category::where('name', 'SUV')->first();
        $luxuryCategory = Category::where('name', 'Luxury')->first();

        // Sample cars data
        $cars = [
            // Economy cars
            [
                'brand' => 'Toyota',
                'model' => 'Corolla',
                'description' => 'Reliable and fuel-efficient compact sedan, perfect for city driving. Features include automatic transmission, air conditioning, and modern safety features.',
                'license_plate' => 'ECO-001',
                'status' => 'available',
                'category_id' => $economyCategory->id,
                'daily_rate' => 45.00,
                'year' => 2022,
                'mileage' => 15000,
                'color' => 'Silver',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'slug' => 'toyota-corolla-2022',
            ],
            [
                'brand' => 'Honda',
                'model' => 'Civic',
                'description' => 'Sporty compact car with excellent fuel economy. Includes backup camera, Apple CarPlay/Android Auto, and advanced safety features.',
                'license_plate' => 'ECO-002',
                'status' => 'available',
                'category_id' => $economyCategory->id,
                'daily_rate' => 48.00,
                'year' => 2023,
                'mileage' => 8000,
                'color' => 'Blue',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'slug' => 'honda-civic-2023',
            ],
            [
                'brand' => 'Hyundai',
                'model' => 'Elantra',
                'description' => 'Modern sedan with great value, featuring a comfortable interior and good fuel efficiency. Includes smart cruise control and lane keeping assist.',
                'license_plate' => 'ECO-003',
                'status' => 'available',
                'category_id' => $economyCategory->id,
                'daily_rate' => 42.00,
                'year' => 2022,
                'mileage' => 12000,
                'color' => 'White',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'slug' => 'hyundai-elantra-2022',
            ],

            // SUVs
            [
                'brand' => 'Toyota',
                'model' => 'RAV4',
                'description' => 'Popular compact SUV with ample cargo space and high safety ratings. Features include all-wheel drive and advanced driver assistance.',
                'license_plate' => 'SUV-001',
                'status' => 'available',
                'category_id' => $suvCategory->id,
                'daily_rate' => 75.00,
                'year' => 2023,
                'mileage' => 10000,
                'color' => 'Black',
                'transmission' => 'automatic',
                'fuel_type' => 'hybrid',
                'slug' => 'toyota-rav4-2023',
            ],
            [
                'brand' => 'Honda',
                'model' => 'CR-V',
                'description' => 'Versatile SUV with excellent reliability and comfort. Includes hands-free power tailgate and wireless phone charging.',
                'license_plate' => 'SUV-002',
                'status' => 'available',
                'category_id' => $suvCategory->id,
                'daily_rate' => 70.00,
                'year' => 2022,
                'mileage' => 15000,
                'color' => 'Gray',
                'transmission' => 'automatic',
                    'fuel_type' => 'petrol',
                'slug' => 'honda-cr-v-2022',
            ],
            [
                'brand' => 'Ford',
                'model' => 'Explorer',
                'description' => 'Spacious three-row SUV perfect for family trips. Features include third-row seating, panoramic sunroof, and advanced 4WD system.',
                'license_plate' => 'SUV-003',
                'status' => 'available',
                'category_id' => $suvCategory->id,
                'daily_rate' => 85.00,
                'year' => 2023,
                'mileage' => 5000,
                'color' => 'Red',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'slug' => 'ford-explorer-2023',
            ],

            // Luxury cars
            [
                'brand' => 'Mercedes-Benz',
                'model' => 'E-Class',
                'description' => 'Elegant luxury sedan with premium features. Includes leather interior, premium sound system, and advanced driver assistance.',
                'license_plate' => 'LUX-001',
                'status' => 'available',
                'category_id' => $luxuryCategory->id,
                'daily_rate' => 150.00,
                'year' => 2023,
                'mileage' => 8000,
                'color' => 'Black',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'slug' => 'mercedes-e-class-2023',
            ],
            [
                'brand' => 'BMW',
                'model' => '5 Series',
                'description' => 'Dynamic luxury sedan combining performance and comfort. Features include premium leather seats, harman/kardon sound system, and BMW iDrive.',
                'license_plate' => 'LUX-002',
                'status' => 'available',
                'category_id' => $luxuryCategory->id,
                'daily_rate' => 145.00,
                'year' => 2023,
                'mileage' => 6000,
                'color' => 'White',
                'transmission' => 'automatic',
                'fuel_type' => 'petrol',
                'slug' => 'bmw-5-series-2023',
            ],
            [
                'brand' => 'Audi',
                'model' => 'A6',
                'description' => 'Sophisticated luxury car with cutting-edge technology. Includes Audi virtual cockpit, premium Bang & Olufsen sound, and quattro all-wheel drive.',
                'license_plate' => 'LUX-003',
                'status' => 'available',
                'category_id' => $luxuryCategory->id,
                'daily_rate' => 140.00,
                'year' => 2023,
                'mileage' => 7000,
                'color' => 'Silver',
                'transmission' => 'automatic',
                'fuel_type' => 'hybrid',
                'slug' => 'audi-a6-2023',
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
