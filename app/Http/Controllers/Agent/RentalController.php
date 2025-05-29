<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Rental;
use App\Models\Car;
use App\Models\User;
use App\Models\Reservation;

class RentalController extends Controller
{
    public function create(Request $request)
    {
        $reservation = null;
        $selectedCar = null;

        if ($request->has('reservation_id')) {
            $reservation = Reservation::findOrFail($request->reservation_id);
            $selectedCar = $reservation->car;
        } elseif ($request->has('car_id')) {
            $selectedCar = Car::findOrFail($request->car_id);
        }

        $cars = Car::where('status', 'available')->get();
        $users = User::role('customer')->get();

        return view('agent.rentals.create', compact('cars', 'users', 'reservation', 'selectedCar'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'pickup_location' => 'required|string|max:255',
            'return_location' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $car = Car::findOrFail($request->car_id);
        
        if ($car->status !== 'available') {
            return back()->with('error', 'This car is not available for rental.');
        }

        $rental = Rental::create([
            'user_id' => $request->user_id,
            'car_id' => $request->car_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'pickup_location' => $request->pickup_location,
            'return_location' => $request->return_location,
            'notes' => $request->notes,
            'status' => 'active',
            'total_amount' => $car->daily_rate * now()->parse($request->start_date)->diffInDays($request->end_date),
        ]);

        $car->update(['status' => 'rented']);

        if ($request->has('reservation_id')) {
            $reservation = Reservation::findOrFail($request->reservation_id);
            $reservation->update(['status' => 'completed']);
        }

        return redirect()->route('agent.rentals.active')
            ->with('success', 'Rental created successfully.');
    }

    public function active()
    {
        $rentals = Rental::where('status', 'active')
            ->with(['user', 'car'])
            ->latest()
            ->paginate(10);

        return view('agent.rentals.active', compact('rentals'));
    }

    public function return(Rental $rental)
    {
        if ($rental->status !== 'active') {
            return back()->with('error', 'This rental cannot be returned.');
        }

        $rental->update(['status' => 'completed']);
        $rental->car->update(['status' => 'available']);

        return back()->with('success', 'Rental marked as returned successfully.');
    }
} 