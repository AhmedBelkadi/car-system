<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;

class CarController extends Controller
{
    public function status()
    {
        $cars = Car::with(['category', 'images', 'activeRental', 'maintenanceRecord'])
            ->latest()
            ->paginate(12);

        return view('agent.cars.status', compact('cars'));
    }

    public function available()
    {
        $cars = Car::where('status', 'available')
            ->with(['category', 'images'])
            ->latest()
            ->paginate(12);

        return view('agent.cars.status', compact('cars'));
    }

    public function maintenance()
    {
        $cars = Car::where('status', 'maintenance')
            ->with(['category', 'images', 'maintenanceRecord'])
            ->latest()
            ->paginate(12);

        return view('agent.cars.status', compact('cars'));
    }
} 