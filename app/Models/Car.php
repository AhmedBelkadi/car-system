<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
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
        'features'
    ];

    protected $casts = [
        'features' => 'array'
    ];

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

        // Check for overlapping approved reservations
        $hasOverlappingReservation = $this->reservations()
            ->where('status', 'approved')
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
            ->whereNull('end_date')
            ->where(function ($query) use ($startDate) {
                $query->where('start_date', '<=', $startDate);
            })
            ->exists();

        return !$hasOverlappingReservation && !$hasActiveRental;
    }
}
