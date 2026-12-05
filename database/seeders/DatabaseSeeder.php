<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            UserSeeder::class,
            CategorySeeder::class,
            CarSeeder::class,
            RentalSeeder::class,
            MaintenanceSeeder::class,
            ReservationSeeder::class,
            SettingsTableSeeder::class,
            FooterSettingsSeeder::class,
            PagesTableSeeder::class,
            PostSeeder::class,
        ]);
    }
}
