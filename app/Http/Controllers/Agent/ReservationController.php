<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;

class ReservationController extends Controller
{
    public function pending()
    {
        $reservations = Reservation::where('status', 'pending')
            ->with(['user', 'car'])
            ->latest()
            ->paginate(10);

        return view('agent.reservations.pending', compact('reservations'));
    }
} 