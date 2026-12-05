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
                ->with('error', __('messages.car_unavailable_reservation'));
        }

        return view('user.reservations.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'pickup_location' => 'required|string|max:255',
            'dropoff_location' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);


        $car = Car::findOrFail($request->car_id);
        
        if ($car->status !== 'available') {
            return back()->with('error', __('messages.car_unavailable_reservation'));
        }

        // Check for overlapping reservations
        $hasOverlap = Reservation::where('car_id', $car->id)
            ->where('status', 'pending')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                    ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
            })->exists();

        if ($hasOverlap) {
            return back()->with('error', __('messages.reservation_overlap'));
        }

        $reservation = Reservation::create([
            'user_id' => auth()->id(),
            'car_id' => $request->car_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'pickup_location' => $request->pickup_location,
            'dropoff_location' => $request->dropoff_location,
            'notes' => $request->notes,
            'status' => 'pending',
            'total_amount' => $car->daily_rate * now()->parse($request->start_date)->diffInDays($request->end_date),
        ]);

        return redirect()->route('user.reservations.show', $reservation)
            ->with('success', __('messages.created_successfully', ['resource' => 'Reservation']));
    }

    public function show(Reservation $reservation)
    {
        if ($reservation->user_id !== auth()->id()) {
            abort(403);
        }

        $reservation->load(['car.images', 'car.category']);

        return view('user.reservations.show', compact('reservation'));
    }


    public function cancel(Reservation $reservation)
    {
        if ($reservation->status !== 'pending') {
            return back()->with('error', __('messages.reservation_cannot_cancel'));
        }

        $reservation->update(['status' => 'cancelled']);

        return back()->with('success', __('messages.reservation_cancelled'));
    }
      
} 