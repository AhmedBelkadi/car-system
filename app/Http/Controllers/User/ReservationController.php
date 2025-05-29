<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = auth()->user()->reservations()
            ->with(['car.images'])
            ->latest()
            ->paginate(10);

        return view('user.reservations.index', compact('reservations'));
    }

    public function create(Car $car)
    {
        if ($car->status !== 'available') {
            return redirect()->route('cars.index')
                ->with('error', 'This car is not available for reservation.');
        }

        return view('user.reservations.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'notes' => 'nullable|string',
        ]);

        $car = Car::findOrFail($request->car_id);
        
        if ($car->status !== 'available') {
            return back()->with('error', 'This car is not available for reservation.');
        }

        // Check for overlapping reservations
        $hasOverlap = Reservation::where('car_id', $car->id)
            ->where('status', 'pending')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                    ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
            })->exists();

        if ($hasOverlap) {
            return back()->with('error', 'The selected dates are not available for this car.');
        }

        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'car_id' => $request->car_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'notes' => $request->notes,
            'status' => 'pending',
            'total_amount' => $car->daily_rate * now()->parse($request->start_date)->diffInDays($request->end_date),
        ]);

        return redirect()->route('user.reservations.show', $reservation)
            ->with('success', 'Reservation created successfully. Please wait for confirmation.');
    }

    public function show(Reservation $reservation)
    {
        if ($reservation->user_id !== auth()->id()) {
            abort(403);
        }

        $reservation->load(['car.images', 'car.category']);

        return view('user.reservations.show', compact('reservation'));
    }

    public function destroy(Reservation $reservation)
    {
        if ($reservation->user_id !== auth()->id() || $reservation->status !== 'pending') {
            abort(403);
        }

        $reservation->delete();

        return redirect()->route('user.reservations.index')
            ->with('success', 'Reservation cancelled successfully.');
    }
} 