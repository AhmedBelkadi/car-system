<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Rental;
use App\Models\Reservation;
use Carbon\Carbon;

class CarService
{
    /**
     * Check if a car is available for the given date range
     */
    public function isAvailableForDates(Car $car, $startDate, $endDate): bool
    {
        // Convert dates to Carbon instances
        $startDate = Carbon::parse($startDate)->startOfDay();
        $endDate = Carbon::parse($endDate)->endOfDay();

        // Check if car is available
        if ($car->status !== 'available') {
            return false;
        }

        // Check for overlapping rentals
        $hasOverlappingRental = Rental::where('car_id', $car->id)
            ->where('status', 'active')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<=', $startDate)
                          ->where('end_date', '>=', $endDate);
                    });
            })->exists();

        if ($hasOverlappingRental) {
            return false;
        }

        // Check for overlapping reservations
        $hasOverlappingReservation = Reservation::where('car_id', $car->id)
            ->where('status', 'pending')
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('start_date', '<=', $startDate)
                          ->where('end_date', '>=', $endDate);
                    });
            })->exists();

        return !$hasOverlappingReservation;
    }

    /**
     * Calculate total days between two dates
     */
    public function calculateTotalDays($startDate, $endDate): int
    {
        return Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
    }

    /**
     * Calculate total amount for rental
     */
    public function calculateTotalAmount(Car $car, $startDate, $endDate): float
    {
        $days = $this->calculateTotalDays($startDate, $endDate);
        return $car->daily_rate * $days;
    }

    /**
     * Update car status based on rental end
     */
    public function updateCarStatusAfterRental(Car $car): void
    {
        // Check if car needs maintenance based on rental history
        $totalRentals = $car->rentals()->count();
        $needsMaintenance = $totalRentals > 0 && $totalRentals % 5 === 0;

        $car->status = $needsMaintenance ? 'maintenance' : 'available';
        $car->save();

        if ($needsMaintenance) {
            $car->maintenances()->create([
                'reason' => 'Scheduled maintenance after ' . $totalRentals . ' rentals',
                'scheduled_date' => now(),
                'status' => 'pending'
            ]);
        }
    }
} 