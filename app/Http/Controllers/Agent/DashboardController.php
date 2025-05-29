<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Rental;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        return view('agent.dashboard');
    }
} 