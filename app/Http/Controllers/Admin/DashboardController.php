<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\User;
use App\Models\Rental;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic Statistics
        $totalCars = Car::count();
        $availableCars = Car::where('status', 'available')->count();
        $activeRentals = Rental::where('status', 'active')->count();
        $totalUsers = User::count();

        // Car Status Distribution
        $carStatusData = [
            'series' => [
                Car::where('status', 'available')->count(),
                Car::where('status', 'rented')->count(),
                Car::where('status', 'maintenance')->count()
            ]
        ];

        // Reservation Trends (Last 7 days)
        $lastWeek = collect(range(6, 0))->map(function ($days) {
            $date = Carbon::now()->subDays($days);
            return [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('D'),
                'count' => Reservation::whereDate('created_at', $date)->count()
            ];
        });

        $reservationTrends = [
            'labels' => $lastWeek->pluck('label')->toArray(),
            'data' => $lastWeek->pluck('count')->toArray()
        ];

        // Recent Reservations
        $recentReservations = Reservation::with(['user', 'car'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalCars',
            'availableCars',
            'activeRentals',
            'totalUsers',
            'carStatusData',
            'reservationTrends',
            'recentReservations'
        ));
    }
} 