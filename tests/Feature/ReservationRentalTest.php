<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Category;
use App\Models\Rental;
use App\Models\Reservation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ReservationRentalTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected $car;
    protected $customer;
    protected $agent;

    public function setUp(): void
    {
        parent::setUp();
        
        $this->car = Car::factory()->create();
        $this->customer = User::factory()->customer()->create();
        $this->agent = User::factory()->agent()->create();
    }

    public function test_customer_can_create_reservation()
    {
        $reservationData = [
            'car_id' => $this->car->id,
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow()->addDays(3),
            'notes' => 'Test reservation'
        ];

        $response = $this->actingAs($this->customer)
            ->post(route('user.reservations.store'), $reservationData);

        $response->assertRedirect();
        $this->assertDatabaseHas('reservations', [
            'car_id' => $this->car->id,
            'user_id' => $this->customer->id,
            'status' => 'pending'
        ]);
    }

    public function test_cannot_create_overlapping_reservations()
    {
        // Create an existing reservation
        Reservation::create([
            'car_id' => $this->car->id,
            'user_id' => $this->customer->id,
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow()->addDays(3),
            'status' => 'approved'
        ]);

        // Try to create an overlapping reservation
        $response = $this->actingAs($this->customer)
            ->post(route('user.reservations.store'), [
                'car_id' => $this->car->id,
                'start_date' => Carbon::tomorrow()->addDay(),
                'end_date' => Carbon::tomorrow()->addDays(4),
                'notes' => 'Overlapping reservation'
            ]);

        $response->assertStatus(422);
    }

    public function test_agent_can_convert_reservation_to_rental()
    {
        $reservation = Reservation::create([
            'car_id' => $this->car->id,
            'user_id' => $this->customer->id,
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow()->addDays(3),
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->agent)
            ->post(route('agent.rentals.create_from_reservation', $reservation));

        $response->assertRedirect();
        $this->assertDatabaseHas('rentals', [
            'car_id' => $this->car->id,
            'user_id' => $this->customer->id,
            'reservation_id' => $reservation->id,
            'status' => 'active'
        ]);
    }

    public function test_cannot_rent_maintenance_car()
    {
        $this->car->update(['status' => 'maintenance']);

        $response = $this->actingAs($this->customer)
            ->post(route('user.reservations.store'), [
                'car_id' => $this->car->id,
                'start_date' => Carbon::tomorrow(),
                'end_date' => Carbon::tomorrow()->addDays(3)
            ]);

        $response->assertStatus(422);
    }

    public function test_rental_auto_updates_on_end_date()
    {
        $rental = Rental::create([
            'car_id' => $this->car->id,
            'user_id' => $this->customer->id,
            'start_date' => Carbon::now()->subDays(3),
            'end_date' => Carbon::now()->subDay(),
            'status' => 'active'
        ]);

        $this->artisan('rentals:update-statuses');

        $this->assertDatabaseHas('rentals', [
            'id' => $rental->id,
            'status' => 'completed'
        ]);

        $this->assertDatabaseHas('cars', [
            'id' => $this->car->id,
            'status' => 'available'
        ]);
    }

    public function test_customer_can_only_view_own_reservations()
    {
        $otherCustomer = User::factory()->customer()->create();
        
        $ownReservation = Reservation::create([
            'car_id' => $this->car->id,
            'user_id' => $this->customer->id,
            'start_date' => Carbon::tomorrow(),
            'end_date' => Carbon::tomorrow()->addDays(3),
            'status' => 'pending'
        ]);

        $otherReservation = Reservation::create([
            'car_id' => $this->car->id,
            'user_id' => $otherCustomer->id,
            'start_date' => Carbon::tomorrow()->addDays(4),
            'end_date' => Carbon::tomorrow()->addDays(7),
            'status' => 'pending'
        ]);

        $response = $this->actingAs($this->customer)
            ->get(route('user.reservations.index'));

        $response->assertStatus(200)
            ->assertSee($ownReservation->id)
            ->assertDontSee($otherReservation->id);
    }
} 