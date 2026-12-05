<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Rental;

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

    public function create(Rental $rental)
    {
        // Check if the rental belongs to the authenticated user
        if ($rental->user_id !== auth()->id()) {
            abort(403);
        }

        // Check if the rental is completed
        if ($rental->status !== 'completed') {
            return back()->withErrors(['error' => __('messages.can_only_review_completed_rentals')]);
        }

        // Check if user has already reviewed this rental
        $hasReview = Review::where('rental_id', $rental->id)->exists();
        if ($hasReview) {
            return back()->withErrors(['error' => __('messages.already_reviewed')]);
        }

        return view('user.reviews.create', compact('rental'));
    }

    public function store(Request $request, Rental $rental)
    {
        // Check if the rental belongs to the authenticated user
        if ($rental->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        // Check if the rental is completed
        if ($rental->status !== 'completed') {
            return back()->withErrors(['error' => __('messages.can_only_review_completed_rentals')]);
        }

        // Check if user has already reviewed this rental
        $hasReview = Review::where('rental_id', $rental->id)->exists();
        if ($hasReview) {
            return back()->withErrors(['error' => __('messages.already_reviewed')]);
        }

        $review = new Review([
            'user_id' => auth()->id(),
            'car_id' => $rental->car_id,
            'rental_id' => $rental->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        $review->save();

        return redirect()->route('cars.show', $rental->car_id)
            ->with('success', __('messages.review_submitted'));
    }
} 