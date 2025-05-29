@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>{{ $category->name }}</h1>
            <div>
                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> Edit Category
                </a>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Category Details</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Name:</dt>
                        <dd class="col-sm-8">{{ $category->name }}</dd>

                        <dt class="col-sm-4">Cars Count:</dt>
                        <dd class="col-sm-8">{{ $category->cars->count() }}</dd>

                        <dt class="col-sm-4">Description:</dt>
                        <dd class="col-sm-8">{{ $category->description ?: 'No description available' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Cars in this Category</h5>
                    <a href="{{ route('admin.cars.create', ['category_id' => $category->id]) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> Add Car
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Brand & Model</th>
                                    <th>Status</th>
                                    <th>Daily Rate</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($category->cars as $car)
                                    <tr>
                                        <td>{{ $car->brand }} {{ $car->model }}</td>
                                        <td>
                                            <span class="badge bg-{{ $car->status === 'available' ? 'success' : ($car->status === 'rented' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($car->status) }}
                                            </span>
                                        </td>
                                        <td>${{ number_format($car->daily_rate, 2) }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.cars.show', $car) }}" 
                                                   class="btn btn-sm btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.cars.edit', $car) }}" 
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No cars found in this category.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Category Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="border rounded p-3 text-center">
                                <h6>Available Cars</h6>
                                <h3>{{ $category->cars->where('status', 'available')->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 text-center">
                                <h6>Rented Cars</h6>
                                <h3>{{ $category->cars->where('status', 'rented')->count() }}</h3>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-sm-6">
                            <div class="border rounded p-3 text-center">
                                <h6>Average Daily Rate</h6>
                                <h3>${{ number_format($category->cars->avg('daily_rate'), 2) }}</h3>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="border rounded p-3 text-center">
                                <h6>Total Revenue</h6>
                                <h3>${{ number_format($category->cars->sum('daily_rate'), 2) }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Recent Rentals</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        @forelse($category->cars->flatMap->rentals->sortByDesc('created_at')->take(5) as $rental)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $rental->car->brand }} {{ $rental->car->model }}</h6>
                                    <small>{{ $rental->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1">Rented by {{ $rental->user->name }}</p>
                                <small>From: {{ $rental->start_date->format('Y-m-d') }} - To: {{ $rental->end_date->format('Y-m-d') }}</small>
                            </div>
                        @empty
                            <div class="list-group-item text-center">
                                No recent rentals found.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->
@endsection 