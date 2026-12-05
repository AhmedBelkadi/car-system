<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Rental;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $agent = Auth::user();
        
        // Get total rentals handled by this agent
        $totalRentals = Rental::where('user_id', $agent->id)->count();
        
        // Get active rentals
        $activeRentals = Rental::where('user_id', $agent->id)
            ->where('status', 'active')
            ->count();
            
        // Get recent rentals and reservations
        $recentRentals = Rental::with(['car', 'user'])
            ->where('user_id', $agent->id)
            ->latest()
            ->take(5)
            ->get();
            
        $recentReservations = Reservation::with(['car', 'user'])
            ->whereHas('car', function($query) use ($agent) {
                $query->where('user_id', $agent->id);
            })
            ->latest()
            ->take(5)
            ->get();

        return view('agent.dashboard', compact(
            'totalRentals',
            'activeRentals',
            'recentRentals',
            'recentReservations'
        ));
    }
} 