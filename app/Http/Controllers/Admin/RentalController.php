<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['user', 'car'])
            ->latest()
            ->paginate(10);
        return view('admin.rentals.index', compact('rentals'));
    }

    public function create()
    {
        $cars = Car::where('status', 'available')->get();
        $users = User::whereHas('role', function ($query) {
            $query->where('name', 'customer');
        })->get();
        
        return view('admin.rentals.create', compact('cars', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'car_id' => 'required|exists:cars,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'total_cost' => 'required|numeric|min:0',
            'notes' => 'nullable|string'
        ]);

        // Check if car is available
        $car = Car::findOrFail($request->car_id);
        if ($car->status !== 'available') {
            return back()->with('error', 'Selected car is not available.');
        }

        $rental = Rental::create($validated);
        
        // Update car status
        $car->update(['status' => 'rented']);

        return redirect()->route('admin.rentals.index')
            ->with('success', 'Rental created successfully.');
    }

    public function approve(Rental $rental)
    {
        if ($rental->status !== 'pending') {
            return back()->with('error', 'Rental cannot be approved.');
        }

        $rental->update(['status' => 'approved']);
        $rental->car->update(['status' => 'rented']);

        return back()->with('success', 'Rental approved successfully.');
    }
} 