<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Rental;
use App\Notifications\RentalCreatedNotification;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservation::with(['user', 'car.images', 'car.category'])
            ->latest();

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_range')) {
            switch ($request->date_range) {
                case 'today':
                    $query->whereDate('created_at', Carbon::today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', Carbon::now()->month)
                          ->whereYear('created_at', Carbon::now()->year);
                    break;
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('car', function($q) use ($search) {
                    $q->where('brand', 'like', "%{$search}%")
                      ->orWhere('model', 'like', "%{$search}%")
                      ->orWhere('license_plate', 'like', "%{$search}%");
                });
            });
        }

        $reservations = $query->paginate(10)
            ->withQueryString();

        return view('admin.reservations.index', compact('reservations'));
    }

    public function show(Reservation $reservation)
    {
        $reservation->load(['user', 'car.images', 'car.category']);
        return view('admin.reservations.show', compact('reservation'));
    }

    public function approve(Reservation $reservation)
    {
        if ($reservation->status !== 'pending') {
            return back()->with('error', 'Only pending reservations can be approved.');
        }

        // Check if car is still available
        if ($reservation->car->status !== 'available') {
            return back()->with('error', 'This car is no longer available.');
        }

        // Check for overlapping reservations
        $hasOverlap = Reservation::where('car_id', $reservation->car_id)
            ->where('id', '!=', $reservation->id)
            ->where('status', 'confirmed')
            ->where(function ($query) use ($reservation) {
                $query->whereBetween('start_date', [$reservation->start_date, $reservation->end_date])
                    ->orWhereBetween('end_date', [$reservation->start_date, $reservation->end_date]);
            })->exists();

        if ($hasOverlap) {
            return back()->with('error', 'There is a scheduling conflict with another reservation.');
        }

        $reservation->update(['status' => 'confirmed']);
        
        // Update car status
        if ($reservation->start_date->isToday()) {
            $reservation->car->update(['status' => 'rented']);
        }

        return back()->with('success', 'Reservation has been approved successfully.');
    }

    public function cancel(Reservation $reservation)
    {
        if (!in_array($reservation->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'This reservation cannot be cancelled.');
        }

        $reservation->update(['status' => 'cancelled']);

        // If the car was rented for this reservation, make it available again
        if ($reservation->car->status === 'rented') {
            $reservation->car->update(['status' => 'available']);
        }

        return back()->with('success', 'Reservation has been cancelled successfully.');
    }

    public function export()
    {
        $reservations = Reservation::with(['user', 'car'])
            ->latest()
            ->get();

        $csvFileName = 'reservations-' . now()->format('Y-m-d') . '.csv';
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$csvFileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        $columns = [
            'ID', 'Customer Name', 'Customer Email', 
            'Car', 'License Plate', 'Start Date', 
            'End Date', 'Pickup Location', 'Dropoff Location',
            'Total Amount', 'Status', 'Created At'
        ];

        $callback = function() use ($reservations, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($reservations as $reservation) {
                fputcsv($file, [
                    $reservation->id,
                    $reservation->user->name,
                    $reservation->user->email,
                    $reservation->car->brand . ' ' . $reservation->car->model,
                    $reservation->car->license_plate,
                    $reservation->start_date->format('Y-m-d'),
                    $reservation->end_date->format('Y-m-d'),
                    $reservation->pickup_location,
                    $reservation->dropoff_location,
                    number_format($reservation->total_amount, 2),
                    ucfirst($reservation->status),
                    $reservation->created_at->format('Y-m-d H:i:s')
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function convertToRental(Reservation $reservation)
    {
        // Check if car is still available
        if ($reservation->car->status !== 'available') {
            return back()->with('error', __('messages.reservation_convert_car_not_available'));
        }

        //The reservation is in a confirmed state (not cancelled or already converted).
        if ($reservation->status !== 'confirmed') {
            return back()->with('error', __('messages.reservation_convert_only_confirmed'));
        }

        //Dates are valid (e.g., not in the past).
        if (isInPastDateOnly($reservation->start_date) || isInPastDateOnly($reservation->end_date)) {
            return back()->with('error', __('messages.reservation_convert_dates_in_past'));
        }

        //Prevent duplicate conversions (don't allow converting twice).
        if ($reservation->rental) {
            return back()->with('error', __('messages.reservation_convert_already_converted'));
        }

        //Prevent conversion if the car was assigned to another rental in the meantime.
        if (Rental::where('car_id', $reservation->car_id)->where('status', 'active')->exists()) {
            return back()->with('error', __('messages.reservation_convert_car_already_rented'));
        }

        try {
            DB::beginTransaction();

            // Create rental from reservation
            $rental = Rental::create([
                'user_id' => $reservation->user_id,
                'car_id' => $reservation->car_id,
                'start_date' => $reservation->start_date,
                'end_date' => $reservation->end_date,
                'pickup_location' => $reservation->pickup_location,
                'dropoff_location' => $reservation->dropoff_location,
                'total_amount' => $reservation->total_amount,
                'status' => 'active',
                'notes' => $reservation->notes,
                'reservation_id' => $reservation->id,
                'source' => 'reservation',
                'total_days' => $reservation->end_date->diffInDays($reservation->start_date),
            ]);

            // Update reservation status
            $reservation->update(['status' => 'converted']);

            // Update car status
            $reservation->car->update(['status' => 'rented']);

            DB::commit();

            // Notify the user
            $reservation->user->notify(new RentalCreatedNotification($rental));




            return back()->with('success', __('messages.reservation_converted'));
        } catch (\Exception $e) {
            \Log::error('Reservation Conversion Failed: ' . $e->getMessage());
            DB::rollBack();
            return back()->with('error', __('messages.reservation_convert_failed'));
        }
    }
} 