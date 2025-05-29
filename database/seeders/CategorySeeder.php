<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Economy',
                'description' => 'Affordable and fuel-efficient vehicles for everyday use',
            ],
            [
                'name' => 'SUV',
                'description' => 'Spacious vehicles perfect for family trips and outdoor adventures',
            ],
            [
                'name' => 'Luxury',
                'description' => 'Premium vehicles offering superior comfort and performance',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
