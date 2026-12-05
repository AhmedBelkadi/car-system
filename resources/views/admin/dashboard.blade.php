@extends('layouts.app')

@section('title', __('messages.admin_dashboard'))

@section('content')
<!-- Statistics Summary -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2" style="border-radius: 10px;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">{{ __('messages.total_cars') }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalCars ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-car fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2" style="border-radius: 10px !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">{{ __('messages.available_cars') }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $availableCars ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2" style="border-radius: 10px !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">{{ __('messages.active_rentals') }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeRentals ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-key fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2" style="border-radius: 10px !important;">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">{{ __('messages.total_users') }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row mb-4">
    <!-- Car Status Distribution -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4" style="border-radius: 10px !important;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">{{ __('messages.car_status_distribution') }}</h6>
            </div>
            <div class="card-body">
                <div id="carStatusChart"></div>
            </div>
        </div>
    </div>

    <!-- Reservation Trends -->
    <div class="col-xl-6 col-lg-6">
        <div class="card shadow mb-4" style="border-radius: 10px !important;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">{{ __('messages.reservation_trends') }}</h6>
            </div>
            <div class="card-body">
                <div id="reservationTrendsChart"></div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions and Recent Activity -->
<div class="row">
    <!-- Quick Actions -->
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4" style="border-radius: 10px !important;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">{{ __('messages.quick_actions') }}</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.cars.create') }}" class="btn btn-primary btn-sm mb-2">
                        <i class="fas fa-plus me-2"></i>{{ __('messages.add_new_car') }}
                    </a>
                    <a href="{{ route('admin.reservations.create') }}" class="btn btn-success btn-sm mb-2">
                        <i class="fas fa-calendar-plus me-2"></i>{{ __('messages.create_reservation') }}
                    </a>
                    <a href="{{ route('admin.users.create') }}" class="btn btn-info btn-sm mb-2">
                        <i class="fas fa-user-plus me-2"></i>{{ __('messages.add_new_user') }}
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4" style="border-radius: 10px !important;">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">{{ __('messages.recent_reservations') }}</h6>
            </div>
            <div class="card-body">
                @if(isset($recentReservations) && $recentReservations->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.id') }}</th>
                                    <th>{{ __('messages.user') }}</th>
                                    <th>{{ __('messages.car') }}</th>
                                    <th>{{ __('messages.start_date') }}</th>
                                    <th>{{ __('messages.end_date') }}</th>
                                    <th>{{ __('messages.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentReservations as $reservation)
                                <tr>
                                    <td>{{ $reservation->id }}</td>
                                    <td>{{ $reservation->user->name }}</td>
                                    <td>{{ $reservation->car->name }}</td>
                                    <td>{{ $reservation->start_date }}</td>
                                    <td>{{ $reservation->end_date }}</td>
                                    <td>
                                        <span class="badge text-white bg-{{ $reservation->status === 'pending' ? 'warning' : ($reservation->status === 'approved' ? 'success' : 'danger') }}">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($recentReservations instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        {{ $recentReservations->links('components.pagination') }}
                    @endif
                @else
                    <p class="text-center">{{ __('messages.no_recent_reservations') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Car Status Distribution Chart
    console.log("carStatusData",{!! json_encode($carStatusData['series'] ?? [0, 0, 0]) !!});
    var carStatusOptions = {
        series: {!! json_encode($carStatusData['series'] ?? [0, 0, 0]) !!},
        chart: {
            type: 'donut',
            height: 350
        },
        labels: ['{{ __('messages.available') }}', '{{ __('messages.rented') }}', '{{ __('messages.maintenance') }}'],
        colors: ['#28a745', '#17a2b8', '#dc3545'],
        responsive: [{
            breakpoint: 480,
            options: {
                chart: {
                    width: 200
                },
                legend: {
                    position: 'bottom'
                }
            }
        }]
    };

    var carStatusChart = new ApexCharts(document.querySelector("#carStatusChart"), carStatusOptions);
    carStatusChart.render();

    // Reservation Trends Chart
    var reservationTrendsOptions = {
        series: [{
            name: 'Reservations',
            data: {!! json_encode($reservationTrends['data'] ?? []) !!}
        }],
        chart: {
            height: 350,
            type: 'area',
            toolbar: {
                show: false
            }
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: 'smooth'
        },
        xaxis: {
            categories: {!! json_encode($reservationTrends['labels'] ?? []) !!}
        },
        tooltip: {
            x: {
                format: 'dd/MM/yy'
            },
        },
    };

    var reservationTrendsChart = new ApexCharts(document.querySelector("#reservationTrendsChart"), reservationTrendsOptions);
    reservationTrendsChart.render();
</script>
@endsection 