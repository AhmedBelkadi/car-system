<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Review;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = auth()->user()->rentals()
            ->with(['car.images'])
            ->latest()
            ->paginate(10);

        return view('user.rentals.index', compact('rentals'));
    }

    public function show(Rental $rental)
    {
        if ($rental->user_id !== auth()->id()) {
            abort(403);
        }

        $rental->load(['car.images', 'car.category']);
        $canReview = $rental->status === 'completed' && !Review::where('rental_id', $rental->id)->exists();

        return view('user.rentals.show', compact('rental', 'canReview'));
    }
} 