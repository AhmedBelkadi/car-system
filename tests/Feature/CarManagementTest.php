<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CarManagementTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    protected function createAdminUser()
    {
        return User::factory()->admin()->create();
    }

    public function test_admin_can_view_cars_list()
    {
        $admin = $this->createAdminUser();
        $car = Car::factory()->create();

        $response = $this->actingAs($admin)->get(route('admin.cars.index'));

        $response->assertStatus(200)
            ->assertViewIs('admin.cars.index')
            ->assertSee($car->name);
    }

    public function test_admin_can_create_car()
    {
        $admin = $this->createAdminUser();
        $category = Category::factory()->create();

        $carData = [
            'name' => 'Test Car',
            'description' => 'Test Description',
            'license_plate' => 'ABC123',
            'category_id' => $category->id,
            'year' => 2024,
            'mileage' => 0,
            'status' => 'available'
        ];

        $response = $this->actingAs($admin)->post(route('admin.cars.store'), $carData);

        $response->assertRedirect();
        $this->assertDatabaseHas('cars', $carData);
    }

    public function test_admin_can_update_car()
    {
        $admin = $this->createAdminUser();
        $car = Car::factory()->create();
        $newData = [
            'name' => 'Updated Car',
            'description' => 'Updated Description',
            'license_plate' => 'XYZ789',
            'category_id' => $car->category_id,
            'year' => 2023,
            'mileage' => 5000,
            'status' => 'available'
        ];

        $response = $this->actingAs($admin)
            ->put(route('admin.cars.update', $car), $newData);

        $response->assertRedirect();
        $this->assertDatabaseHas('cars', $newData);
    }

    public function test_admin_can_delete_car()
    {
        $admin = $this->createAdminUser();
        $car = Car::factory()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.cars.destroy', $car));

        $response->assertRedirect();
        $this->assertDatabaseMissing('cars', ['id' => $car->id]);
    }

    public function test_non_admin_cannot_manage_cars()
    {
        $user = User::factory()->customer()->create();
        $car = Car::factory()->create();

        $this->actingAs($user)
            ->get(route('admin.cars.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('admin.cars.store'), [])
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('admin.cars.update', $car), [])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('admin.cars.destroy', $car))
            ->assertForbidden();
    }
} 