<?php

namespace Tests\Feature\Admin;

use App\Models\Rental;
use App\Models\Car;
use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Carbon\Carbon;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_report_page()
    {
        // Create admin and login
        $admin = User::factory()->create(['role_id' => 1]);
        $this->actingAs($admin);

        // Create test data
        $category = Category::factory()->create();
        $car = Car::factory()->create([
            'category_id' => $category->id,
        'daily_rate' => 100,
         'status' => 'available',
          'description' => 'test car', 
          'year' => 2020, 
          'color' => 'red', 
          'fuel_type' => 'gasoline',
           'transmission' => 'automatic', 
           'fuel_type' => 'gasoline', 
           'transmission' => 'automatic', 
        ]);

        // Create some rentals
        $startDate = Carbon::now()->subDays(5);
        $endDate = Carbon::now()->subDays(2);
        
        Rental::factory()->create([
            'car_id' => $car->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_days' => $startDate->diffInDays($endDate),
            'status' => 'completed'
        ]);

        // Test the report page
        $response = $this->get(route('admin.reports.index'));

        $response->assertStatus(200)
                ->assertViewIs('admin.reports.index')
                ->assertViewHas(['dailyRevenue', 'carUtilization', 'mostRentedCars', 'popularCategories']);
    }
}
