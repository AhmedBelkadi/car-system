<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'license_plate',
        'status',
        'category_id',
        'daily_rate',
        'year',
        'mileage',
        'color',
        'brand',
        'model',
        'transmission',
        'fuel_type',
        'slug'
    ];

   

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($car) {
            $car->slug = static::generateUniqueSlug($car);
        });

        static::updating(function ($car) {
            if ($car->isDirty(['brand', 'model', 'year'])) {
                $car->slug = static::generateUniqueSlug($car);
            }
        });
    }

    /**
     * Generate a unique slug for the car.
     */
    protected static function generateUniqueSlug($car)
    {
        $slug = Str::slug("{$car->brand}-{$car->model}-{$car->year}");
        $count = 2;

        while (static::where('slug', $slug)->where('id', '!=', $car->id)->exists()) {
            $slug = Str::slug("{$car->brand}-{$car->model}-{$car->year}-" . $count);
            $count++;
        }

        return $slug;
    }

    /**
     * Get the full name of the car (brand + model)
     */
    public function getNameAttribute(): string
    {
        return "{$this->brand} {$this->model}";
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(CarImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function maintenances(): HasMany
    {
        return $this->hasMany(Maintenance::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function activeRental()
    {
        return $this->hasOne(Rental::class)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->latest();
    }

    public function upcomingReservations()
    {
        return $this->hasMany(Reservation::class)
            ->where('status', 'confirmed')
            ->whereDate('start_date', '>', now())
            ->orderBy('start_date')
            ->take(5);
    }

    public function isAvailableForPeriod($startDate, $endDate)
    {
        // Check if car is in maintenance
        if ($this->status === 'maintenance') {
            return false;
        }

        // Check for overlapping confirmed reservations
        $hasOverlappingReservation = $this->reservations()
            ->where('status', 'confirmed')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<=', $startDate)
                          ->where('end_date', '>=', $endDate);
                    });
            })
            ->exists();

        // Check for active rentals in the period
        $hasActiveRental = $this->rentals()
            ->where('status', 'active')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<=', $startDate)
                          ->where('end_date', '>=', $endDate);
                    });
            })
            ->exists();

        return !$hasOverlappingReservation && !$hasActiveRental;
    }
}
