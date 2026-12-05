<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('messages.car_rental_system_report') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #333;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table th, .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table th {
            background-color: #f5f5f5;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        .stat-card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }
        .stat-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ __('messages.car_rental_system_report') }}</h1>
        <p>{{ __('messages.generated_on') }} {{ now()->format('F j, Y') }}</p>
    </div>

    <!-- Revenue Overview -->
    <div class="section">
        <h2 class="section-title">{{ __('messages.revenue_overview_30') }}</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('messages.date') }}</th>
                    <th>{{ __('messages.revenue') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dailyRevenue as $revenue)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($revenue->date)->format('M j, Y') }}</td>
                        <td>${{ number_format($revenue->revenue, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Car Utilization -->
    <div class="section">
        <h2 class="section-title">{{ __('messages.car_utilization_rates') }}</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('messages.car') }}</th>
                    <th>{{ __('messages.total_rentals') }}</th>
                    <th>{{ __('messages.total_days_rented') }}</th>
                    <th>{{ __('messages.utilization_rate') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($carUtilization as $car)
                    <tr>
                        <td>{{ $car->brand }} {{ $car->model }}</td>
                        <td>{{ $car->total_rentals }}</td>
                        <td>{{ $car->total_days_rented }}</td>
                        <td>{{ number_format($car->utilization_rate, 1) }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Most Rented Cars -->
    <div class="section">
        <h2 class="section-title">{{ __('messages.most_rented_cars') }}</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('messages.car') }}</th>
                    <th>{{ __('messages.category') }}</th>
                    <th>{{ __('messages.total_rentals') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mostRentedCars as $car)
                    <tr>
                        <td>{{ $car->brand }} {{ $car->model }}</td>
                        <td>{{ $car->category }}</td>
                        <td>{{ $car->rental_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Category Performance -->
    <div class="section">
        <h2 class="section-title">{{ __('messages.category_performance') }}</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>{{ __('messages.category') }}</th>
                    <th>{{ __('messages.total_rentals') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($popularCategories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->rental_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html> 