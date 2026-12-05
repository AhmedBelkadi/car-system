<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $query = Car::with(['category', 'images'])
        ->whereIn('status', ['available', 'reserved']);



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

    return view('user.home', compact('carsArray', 'categories', 'brands'));
    }

    
}
