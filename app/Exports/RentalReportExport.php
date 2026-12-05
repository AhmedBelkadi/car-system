<?php

namespace App\Exports;

use App\Models\Rental;
use App\Models\Car;
use App\Models\Category;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\DB;

class RentalReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        $startDate = $this->request->input('start_date', now()->subDays(30));
        $endDate = $this->request->input('end_date', now());

        return Rental::select(
            'rentals.id',
            'cars.brand as car_brand',
            'cars.model as car_model',
            'categories.name as category_name',
            'users.name as customer_name',
            'rentals.start_date',
            'rentals.end_date',
            'rentals.total_days',
            'cars.daily_rate',
            DB::raw('cars.daily_rate * rentals.total_days as total_cost'),
            'rentals.status'
        )
        ->join('cars', 'rentals.car_id', '=', 'cars.id')
        ->join('categories', 'cars.category_id', '=', 'categories.id')
        ->join('users', 'rentals.user_id', '=', 'users.id')
        ->whereBetween('rentals.created_at', [$startDate, $endDate])
        ->orderBy('rentals.created_at', 'desc')
        ->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Car',
            'Category',
            'Customer',
            'Start Date',
            'End Date',
            'Total Days',
            'Daily Rate',
            'Total Cost',
            'Status'
        ];
    }

    public function map($rental): array
    {
        return [
            $rental->id,
            $rental->car_brand . ' ' . $rental->car_model,
            $rental->category_name,
            $rental->customer_name,
            $rental->start_date->format('Y-m-d'),
            $rental->end_date->format('Y-m-d'),
            $rental->total_days,
            '$' . number_format($rental->daily_rate, 2),
            '$' . number_format($rental->total_cost, 2),
            ucfirst($rental->status)
        ];
    }
} 