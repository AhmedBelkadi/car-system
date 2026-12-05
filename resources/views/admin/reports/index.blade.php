@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2 mb-1">{{ __('messages.reports_analytics') }}</h1>
            <p class="text-muted">{{ __('messages.business_insights') }}</p>
        </div>
        <div class="col-md-4 text-md-end">
            <div class="btn-group">
                <a href="{{ route('admin.reports.export.pdf') }}" class="btn btn-primary">
                    <i class="fas fa-file-pdf me-2"></i>{{ __('messages.export_pdf') }}
                </a>
                <a href="{{ route('admin.reports.export.excel') }}" class="btn btn-success">
                    <i class="fas fa-file-excel me-2"></i>{{ __('messages.export_excel') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Revenue Chart -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">{{ __('messages.revenue_overview') }}</h5>
            <span class="badge bg-primary text-white">
                <i class="fas fa-chart-line me-1"></i>
                {{ __('messages.last_30_days') }}
            </span>
        </div>
        <div class="card-body">
            <div id="revenueChart" style="height: 320px;"></div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row mb-4">
        <!-- Car Utilization -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('messages.car_utilization_rates') }}</h5>
                    <span class="badge bg-info text-white">
                        <i class="fas fa-percentage me-1"></i>
                        {{ __('messages.usage_rate') }}
                    </span>
                </div>
                <div class="card-body">
                    @foreach($carUtilization as $car)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>{{ $car->brand }} {{ $car->model }}</span>
                                <span>{{ number_format($car->utilization_rate, 1) }}%</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                                     role="progressbar" 
                                     style="width: {{ $car->utilization_rate }}%" 
                                     aria-valuenow="{{ $car->utilization_rate }}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Most Popular Cars -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('messages.most_rented_cars') }}</h5>
                    <span class="badge bg-success text-white">
                        <i class="fas fa-star me-1"></i>
                        {{ __('messages.top_5') }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($mostRentedCars as $car)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-0">{{ $car->brand }} {{ $car->model }}</h6>
                                    <small class="text-muted">{{ $car->category }}</small>
                                </div>
                                <span class="badge bg-primary rounded-pill text-white">
                                    {{ $car->rental_count }} {{ __('messages.rental_count') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Performance -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">{{ __('messages.category_performance') }}</h5>
            <span class="badge bg-secondary text-white">
                <i class="fas fa-chart-pie me-1"></i>
                {{ __('messages.by_category') }}
            </span>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($popularCategories as $category)
                    <div class="col-md-6 col-lg-3 mb-4">
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="card-title mb-0">{{ $category->name }}</h6>
                                    <i class="fas fa-car text-muted"></i>
                                </div>
                                <h3 class="text-primary mb-0">{{ $category->rental_count }}</h3>
                                <small class="text-muted">{{ __('messages.total_rentals') }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // Revenue Chart
    const revenueData = @json($dailyRevenue);
    
    const options = {
        chart: {
            type: 'area',
            height: 320,
            fontFamily: '-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif',
            toolbar: {
                show: false
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800,
                animateGradually: {
                    enabled: true,
                    delay: 150
                },
                dynamicAnimation: {
                    enabled: true,
                    speed: 350
                }
            }
        },
        series: [{
            name: '{{ __('messages.revenue') }}',
            data: revenueData.map(item => item.revenue)
        }],
        xaxis: {
            categories: revenueData.map(item => item.date),
            type: 'datetime',
            labels: {
                style: {
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            labels: {
                formatter: function(value) {
                    return '$' + value.toFixed(2);
                }
            }
        },
        colors: ['#0d6efd'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.3,
                stops: [0, 90, 100]
            }
        },
        stroke: {
            curve: 'smooth',
            width: 2
        },
        dataLabels: {
            enabled: false
        },
        tooltip: {
            theme: 'light',
            y: {
                formatter: function(value) {
                    return '$' + value.toFixed(2);
                }
            }
        },
        grid: {
            borderColor: '#e9ecef',
            strokeDashArray: 4,
            xaxis: {
                lines: {
                    show: true
                }
            },
            yaxis: {
                lines: {
                    show: true
                }
            }
        }
    };

    const chart = new ApexCharts(document.querySelector("#revenueChart"), options);
    chart.render();
</script>
@endsection 