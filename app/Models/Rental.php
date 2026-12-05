<?php

namespace App\Models;

use App\Services\CarService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rental extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'car_id',
        'start_date',
        'end_date',
        'pickup_location',
        'dropoff_location',
        'total_amount',
        'status',
        'notes'
        ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'total_amount' => 'decimal:2'
    ];

    protected static function booted(): void
    {
        static::creating(function (Rental $rental) {
            if ($rental->total_days === null && $rental->start_date && $rental->end_date) {
                $rental->total_days = $rental->start_date->diffInDays($rental->end_date);
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

   

    public function review()
    {
        return $this->hasOne(Review::class);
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

    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->end_date);
    }
}
