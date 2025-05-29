<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Car;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = auth()->user()->reviews()
            ->with(['car' => function($query) {
                $query->select('id', 'name')
                    ->with('images:id,car_id,path');
            }])
            ->latest()
            ->paginate(10);

        return view('user.reviews.index', compact('reviews'));
    }

    public function create(Request $request)
    {
        $car = Car::findOrFail($request->car);
        return view('user.reviews.create', compact('car'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'car_id' => ['required', 'exists:cars,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        // Check if user has rented this car and completed the rental
        $hasRented = auth()->user()->rentals()
            ->where('car_id', $request->car_id)
            ->where('status', 'completed')
            ->exists();

        if (!$hasRented) {
            return back()->withErrors(['error' => 'You can only review cars that you have rented.']);
        }

        // Check if user has already reviewed this car
        $hasReviewed = auth()->user()->reviews()
            ->where('car_id', $request->car_id)
            ->exists();

        if ($hasReviewed) {
            return back()->withErrors(['error' => 'You have already reviewed this car.']);
        }

        auth()->user()->reviews()->create([
            'car_id' => $request->car_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->route('user.reviews.index')->with('success', 'Review submitted successfully!');
    }
} 