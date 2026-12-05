<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Category;
use App\Services\SeoService;
use Illuminate\Http\Request;

class CustomerCarController extends Controller
{
    protected $seoService;

    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
    }

    public function index(Request $request)
    {
        $this->seoService->setDefaultSeo();

        $query = Car::with(['category', 'images'])
            ->whereIn('status', ['available', 'reserved']);

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('daily_rate', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('daily_rate', '<=', $request->max_price);
        }

        // Name filter
        if ($request->filled('name')) {
            $query->where(function($q) use ($request) {
                $q->where('brand', 'like', '%' . $request->name . '%')
                  ->orWhere('model', 'like', '%' . $request->name . '%');
            });
        }

        // Availability filter
        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('status', 'available');
            } elseif ($request->availability === 'unavailable') {
                $query->whereIn('status', ['rented', 'maintenance']);
            }
        }

        $cars = $query->latest()->paginate(12);
        
        // Convert Eloquent collections to arrays
        $carsArray = $cars->through(function ($car) {
            return [
                'id' => $car->id,
                'brand' => $car->brand,
                'model' => $car->model,
                'status' => $car->status,
                'daily_rate' => $car->daily_rate,
                'year' => $car->year,
                'slug' => $car->slug,
                'transmission' => $car->transmission,
                'category' => [
                    'id' => $car->category->id,
                    'name' => $car->category->name,
                ],
                'images' => $car->images->map(function ($image) {
                    return ['path' => $image->path];
                })->toArray(),
            ];
        });

        $categories = Category::all()->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
            ];
        });

        $brands = Car::distinct('brand')->pluck('brand');

        return view('user.cars.index', compact('carsArray', 'categories', 'brands'));
    }

    public function show(Car $car)
    {
        $this->seoService->setCarSeo($car);
        
        $car->load(['category', 'images', 'reviews.user', 'rentals']);
        
        // Get related cars based on the same category and similar characteristics
        $relatedCars = Car::with(['category', 'images'])
            ->where('id', '!=', $car->id) // Exclude current car
            ->where(function($query) use ($car) {
                $query->where('category_id', $car->category_id) // Same category
                    ->orWhere(function($q) use ($car) {
                        $q->whereBetween('daily_rate', [$car->daily_rate * 0.8, $car->daily_rate * 1.2]) // Similar price range (±20%)
                            ->where('transmission', $car->transmission); // Same transmission type
                    });
            })
            ->limit(8) // Limit to 8 related cars
            ->latest()
            ->get();

        return view('user.cars.show', compact('car', 'relatedCars'));
    }
} 