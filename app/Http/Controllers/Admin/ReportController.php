<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Models\Car;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PDF;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RentalReportExport;

class ReportController extends Controller
{
    public function index()
    {
        // Get daily revenue for the last 30 days
        $dailyRevenue = Rental::select(DB::raw('DATE(rentals.created_at) as date'))
            ->selectRaw('SUM(cars.daily_rate * rentals.total_days) as revenue')
            ->join('cars', 'rentals.car_id', '=', 'cars.id')
            ->whereDate('rentals.created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Get car utilization rates
        $carUtilization = Car::select('cars.id', 'cars.brand')
            ->selectRaw('COUNT(rentals.id) as total_rentals')
            ->selectRaw('SUM(rentals.total_days) as total_days_rented')
            ->leftJoin('rentals', 'cars.id', '=', 'rentals.car_id')
            ->groupBy('cars.id', 'cars.brand')
            ->get()
            ->map(function ($car) {
                $totalDays = now()->diffInDays($car->created_at ?: now());
                $car->utilization_rate = $totalDays > 0 ? ($car->total_days_rented / $totalDays) * 100 : 0;
                return $car;
            });

        // Get most rented cars
        $mostRentedCars = Car::select('cars.id', 'cars.brand', 'categories.name as category')
            ->selectRaw('COUNT(rentals.id) as rental_count')
            ->leftJoin('rentals', 'cars.id', '=', 'rentals.car_id')
            ->leftJoin('categories', 'cars.category_id', '=', 'categories.id')
            ->groupBy('cars.id', 'cars.brand', 'categories.name')
            ->orderByDesc('rental_count')
            ->limit(5)
            ->get();

        // Get most popular categories
        $popularCategories = Category::select('categories.id', 'categories.name')
            ->selectRaw('COUNT(rentals.id) as rental_count')
            ->leftJoin('cars', 'categories.id', '=', 'cars.category_id')
            ->leftJoin('rentals', 'cars.id', '=', 'rentals.car_id')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('rental_count')
            ->get();

        return view('admin.reports.index', compact(
            'dailyRevenue',
            'carUtilization',
            'mostRentedCars',
            'popularCategories'
        ));
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getReportData($request);
        $pdf = PDF::loadView('admin.reports.pdf', $data);
        
        return $pdf->download('rental-report.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new RentalReportExport($request), 'rental-report.xlsx');
    }

    private function getReportData(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30));
        $endDate = $request->input('end_date', now());

        // Get daily revenue for the last 30 days
        $dailyRevenue = Rental::select(DB::raw('DATE(rentals.created_at) as date'))
            ->selectRaw('SUM(cars.daily_rate * rentals.total_days) as revenue')
            ->join('cars', 'rentals.car_id', '=', 'cars.id')
            ->whereDate('rentals.created_at', '>=', $startDate)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Get car utilization rates
        $carUtilization = Car::select('cars.id', 'cars.name')
            ->selectRaw('COUNT(rentals.id) as total_rentals')
            ->selectRaw('SUM(rentals.total_days) as total_days_rented')
            ->leftJoin('rentals', 'cars.id', '=', 'rentals.car_id')
            ->groupBy('cars.id', 'cars.name')
            ->get()
            ->map(function ($car) {
                $totalDays = now()->diffInDays($car->created_at ?: now());
                $car->utilization_rate = $totalDays > 0 ? ($car->total_days_rented / $totalDays) * 100 : 0;
                return $car;
            });

        // Get most rented cars
        $mostRentedCars = Car::select('cars.id', 'cars.name', 'categories.name as category')
            ->selectRaw('COUNT(rentals.id) as rental_count')
            ->leftJoin('rentals', 'cars.id', '=', 'rentals.car_id')
            ->leftJoin('categories', 'cars.category_id', '=', 'categories.id')
            ->groupBy('cars.id', 'cars.name', 'categories.name')
            ->orderByDesc('rental_count')
            ->limit(5)
            ->get();

        // Get most popular categories
        $popularCategories = Category::select('categories.id', 'categories.name')
            ->selectRaw('COUNT(rentals.id) as rental_count')
            ->leftJoin('cars', 'categories.id', '=', 'cars.category_id')
            ->leftJoin('rentals', 'cars.id', '=', 'rentals.car_id')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('rental_count')
            ->get();

        return [
            'dailyRevenue' => $dailyRevenue,
            'carUtilization' => $carUtilization,
            'mostRentedCars' => $mostRentedCars,
            'popularCategories' => $popularCategories,
            'period' => [
                'start' => $startDate,
                'end' => $endDate
            ]
        ];
    }
} 