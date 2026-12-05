<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::with(['user', 'car'])
            ->latest()
            ->paginate(10);
        return view('admin.reviews.index', compact('reviews'));
    }

    public function show(Review $review)
    {
        return view('admin.reviews.show', compact('review'));
    }

    public function approve(Review $review)
    {
        $review->update(['status' => 'approved']);
        return back()->with('success', __('messages.review_approved'));
    }

    public function destroy(Review $review)
    {
        $review->delete();
        return back()->with('success', __('messages.deleted_successfully', ['resource' => 'Review']));
    }
} 