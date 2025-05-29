<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Category;
use App\Models\Rental;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $agent;
    protected $customer;
    protected $car;
    protected $reservation;
    protected $rental;

    public function setUp(): void
    {
        parent::setUp();
        
        // Create users with different roles
        $this->admin = User::factory()->admin()->create();
        $this->agent = User::factory()->agent()->create();
        $this->customer = User::factory()->customer()->create();

        // Create test data
        $this->car = Car::factory()->create();
        $this->reservation = Reservation::create([
            'car_id' => $this->car->id,
            'user_id' => $this->customer->id,
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow()->addDays(3),
            'status' => 'pending'
        ]);
        $this->rental = Rental::create([
            'car_id' => $this->car->id,
            'user_id' => $this->customer->id,
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays(3),
            'status' => 'active'
        ]);
    }

    public function test_admin_access_rights()
    {
        $this->actingAs($this->admin);

        // Admin can access all areas
        $this->get(route('admin.dashboard'))->assertSuccessful();
        $this->get(route('admin.cars.index'))->assertSuccessful();
        $this->get(route('admin.categories.index'))->assertSuccessful();
        $this->get(route('admin.users.index'))->assertSuccessful();
        $this->get(route('admin.rentals.index'))->assertSuccessful();
    }

    public function test_agent_access_rights()
    {
        $this->actingAs($this->agent);

        // Agent can access their areas
        $this->get(route('agent.dashboard'))->assertSuccessful();
        $this->get(route('agent.rentals.index'))->assertSuccessful();
        $this->get(route('agent.reservations.index'))->assertSuccessful();

        // Agent cannot access admin areas
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_customer_access_rights()
    {
        $this->actingAs($this->customer);

        // Customer can access their areas
        $this->get(route('user.dashboard'))->assertSuccessful();
        $this->get(route('user.reservations.index'))->assertSuccessful();
        $this->get(route('user.rentals.index'))->assertSuccessful();

        // Customer cannot access admin/agent areas
        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('agent.dashboard'))->assertForbidden();
    }

    public function test_guest_access_rights()
    {
        // Guest can access public areas
        $this->get(route('home'))->assertSuccessful();
        $this->get(route('cars.index'))->assertSuccessful();
        $this->get(route('cars.show', $this->car))->assertSuccessful();

        // Guest cannot access protected areas
        $this->get(route('user.dashboard'))->assertRedirect(route('login'));
        $this->get(route('agent.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_customer_data_isolation()
    {
        $otherCustomer = User::factory()->customer()->create();
        $otherReservation = Reservation::create([
            'car_id' => $this->car->id,
            'user_id' => $otherCustomer->id,
            'start_date' => Carbon::tomorrow()->addDays(4),
            'end_date' => Carbon::tomorrow()->addDays(7),
            'status' => 'pending'
        ]);

        $this->actingAs($this->customer);

        // Customer can only see their own data
        $response = $this->get(route('user.reservations.index'));
        $response->assertSee($this->reservation->id)
            ->assertDontSee($otherReservation->id);
    }

    public function test_agent_rental_management()
    {
        $this->actingAs($this->agent);

        // Agent can manage rentals
        $this->get(route('agent.rentals.show', $this->rental))->assertSuccessful();
        $this->get(route('agent.reservations.show', $this->reservation))->assertSuccessful();

        // Agent cannot modify customer data
        $this->put(route('user.profile.update', $this->customer))->assertForbidden();
    }

    public function test_admin_full_access()
    {
        $this->actingAs($this->admin);

        // Admin has full access
        $this->get(route('admin.users.show', $this->customer))->assertSuccessful();
        $this->get(route('admin.rentals.show', $this->rental))->assertSuccessful();
        $this->get(route('admin.cars.edit', $this->car))->assertSuccessful();
    }
} 