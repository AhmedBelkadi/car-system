<?php

namespace App\Models;

use App\Services\CarService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'user_id',
        'start_date',
        'end_date',
        'status',
        'notes',
        'pickup_location',
        'dropoff_location',
        'total_amount'
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if reservation can be created
     */
    public function canBeCreated(): bool
    {
        $carService = new CarService();
        
        // Check if car is available for the dates
        if (!$carService->isAvailableForDates($this->car, $this->start_date, $this->end_date)) {
            return false;
        }

        // Check if dates are in the future
        if (Carbon::parse($this->start_date)->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Convert reservation to rental
     */
    public function convertToRental(): ?Rental
    {
        if ($this->status !== 'pending') {
            return null;
        }

        $rental = new Rental([
            'car_id' => $this->car_id,
            'user_id' => $this->user_id,
            'reservation_id' => $this->id,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'status' => 'active'
        ]);

        if (!$rental->canBeCreated()) {
            return null;
        }

        $rental->save();
        $rental->calculateAndSetTotalAmount();

        // Update car status
        $this->car->status = 'rented';
        $this->car->save();

        // Update reservation status
        $this->status = 'converted';
        $this->save();

        return $rental;
    }

    /**
     * Get total days
     */
    public function getTotalDays(): int
    {
        $carService = new CarService();
        return $carService->calculateTotalDays($this->start_date, $this->end_date);
    }

    /**
     * Calculate estimated total amount
     */
    public function getEstimatedAmount(): float
    {
        $carService = new CarService();
        return $carService->calculateTotalAmount($this->car, $this->start_date, $this->end_date);
    }
}
