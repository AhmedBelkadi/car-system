<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Category;
use App\Models\CarImage;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function index(Request $request)
    {
        $query = Car::query()->with('category');

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('brand', 'like', '%' . $request->search . '%')
                  ->orWhere('model', 'like', '%' . $request->search . '%');
            });
        }

        $cars = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();
        
        return view('admin.cars.index', compact('cars', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.cars.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|unique:cars',
            'category_id' => 'required|exists:categories,id',
            'daily_rate' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'mileage' => 'required|numeric|min:0',
            'color' => 'required|string|max:50',
            'transmission' => 'required|in:manual,automatic',
            'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
            'description' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $car = Car::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('cars', 'public');
                $car->images()->create(['path' => $path]);
            }
        }

        return redirect()->route('admin.cars.index')
            ->with('success', __('messages.created_successfully', ['resource' => 'Car']));
    }

    public function show(Car $car)
    {
        $car->load([
            'category',
            'images',
            'reviews.user',
            'maintenances',
            'activeRental.user',
            'upcomingReservations.user'
        ]);
        
        return view('admin.cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        $categories = Category::all();
        return view('admin.cars.edit', compact('car', 'categories'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|unique:cars,license_plate,' . $car->id,
            'category_id' => 'required|exists:categories,id',
            'daily_rate' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'mileage' => 'required|numeric|min:0',
            'color' => 'required|string|max:50',
            'transmission' => 'required|in:manual,automatic',
            'fuel_type' => 'required|in:petrol,diesel,electric,hybrid',
            'description' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $car->update($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('cars', 'public');
                $car->images()->create(['path' => $path]);
            }
        }

        return redirect()->route('admin.cars.index')
            ->with('success', __('messages.updated_successfully', ['resource' => 'Car']));
    }

    public function destroy(Car $car)
    {
        // Delete associated images from storage
        foreach ($car->images as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }

        $car->delete();

        return redirect()->route('admin.cars.index')
            ->with('success', __('messages.deleted_successfully', ['resource' => 'Car']));
    }

    public function showImages(Car $car)
    {
        try {
            $car->load(['images' => function($query) {
                $query->orderBy('is_primary', 'desc');
            }]);
            
            return view('admin.cars.images', compact('car'));
        } catch (\Exception $e) {
            return redirect()->route('admin.cars.index')
                ->with('error', 'Error loading car images: ' . $e->getMessage());
        }
    }

    public function storeImages(Request $request, Car $car)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'is_primary' => 'nullable|array',
            'is_primary.*' => 'nullable|boolean'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                try {
                    // Generate a unique filename
                    $filename = uniqid() . '_' . time() . '.' . $image->getClientOriginalExtension();
                    $path = 'cars/' . $filename;

                    // Store the image in the public disk
                    $image->storeAs('cars', $filename, 'public');
                    
                    // Create image record
                    $carImage = new CarImage([
                        'path' => $path,
                        'is_primary' => isset($request->is_primary[$key]) && $request->is_primary[$key] == 1
                    ]);

                    $car->images()->save($carImage);
                } catch (\Exception $e) {
                    \Log::error('Error uploading image: ' . $e->getMessage());
                    continue;
                }
            }

            return back()->with('success', 'Images uploaded successfully');
        }

        return back()->with('error', 'No images were uploaded');
    }

    public function deleteImage(CarImage $image)
    {
        // Delete the main image
        if (Storage::exists($image->path)) {
            Storage::delete($image->path);
        }

        // Delete the thumbnail
        $thumbnailPath = 'thumbnails/' . basename($image->path);
        if (Storage::exists($thumbnailPath)) {
            Storage::delete($thumbnailPath);
        }

        $image->delete();

        return back()->with('success', 'Image deleted successfully');
    }

    public function setPrimaryImage(CarImage $image)
    {
        // Remove primary status from all other images of this car
        CarImage::where('car_id', $image->car_id)
            ->where('id', '!=', $image->id)
            ->update(['is_primary' => false]);

        // Set this image as primary
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Primary image updated successfully');
    }
} 