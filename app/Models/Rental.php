<?php

namespace App\Models;

use App\Services\CarService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rental extends Model
{
    protected $fillable = [
        'car_id',
        'user_id',
        'reservation_id',
        'start_date',
        'end_date',
        'total_amount',
        'status',
        'notes'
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

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    /**
     * Check if rental can be created
     */
    public function canBeCreated(): bool
    {
        $carService = new CarService();
        
        // Check if car is available for the dates
        if (!$carService->isAvailableForDates($this->car, $this->start_date, $this->end_date)) {
            return false;
        }

        // Check if car is in proper status
        if ($this->car->status === 'maintenance') {
            return false;
        }

        return true;
    }

    /**
     * End the rental and update car status
     */
    public function endRental(): void
    {
        $this->status = 'completed';
        $this->save();

        $carService = new CarService();
        $carService->updateCarStatusAfterRental($this->car);
    }

    /**
     * Calculate and set the total amount
     */
    public function calculateAndSetTotalAmount(): void
    {
        $carService = new CarService();
        $this->total_amount = $carService->calculateTotalAmount(
            $this->car,
            $this->start_date,
            $this->end_date
        );
        $this->save();
    }

    /**
     * Get total rental days
     */
    public function getTotalDays(): int
    {
        $carService = new CarService();
        return $carService->calculateTotalDays($this->start_date, $this->end_date);
    }

    /**
     * Check if rental has ended
     */
    public function hasEnded(): bool
    {
        return Carbon::now()->isAfter($this->end_date);
    }
}
