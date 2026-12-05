@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2 mb-1">Welcome Back, {{ Auth::user()->name }}!</h1>
            <p class="text-muted">Here's what's happening with your rentals today.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row mb-4">
        <!-- Total Rentals Card -->
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle p-3 bg-primary bg-opacity-10">
                            <i class="fas fa-car text-primary"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="card-title mb-1">Total Rentals</h6>
                            <h2 class="mb-0 text-primary">{{ $totalRentals }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Rentals Card -->
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle p-3 bg-success bg-opacity-10">
                            <i class="fas fa-key text-success"></i>
                        </div>
                        <div class="ms-3">
                            <h6 class="card-title mb-1">Active Rentals</h6>
                            <h2 class="mb-0 text-success">{{ $activeRentals }}</h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-4">
        <h2 class="h4 mb-3">Quick Actions</h2>
        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('agent.rentals.create') }}" class="card h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle p-3 bg-primary bg-opacity-10">
                            <i class="fas fa-plus text-primary"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="card-title mb-1">New Rental</h5>
                            <p class="card-text text-muted small">Start a new car rental</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('agent.rentals.active') }}" class="card h-100 text-decoration-none">
                    <div class="card-body d-flex align-items-center">
                        <div class="rounded-circle p-3 bg-success bg-opacity-10">
                            <i class="fas fa-list text-success"></i>
                        </div>
                        <div class="ms-3">
                            <h5 class="card-title mb-1">Active Rentals</h5>
                            <p class="card-text text-muted small">View ongoing rentals</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <!-- Recent Rentals -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="h5 mb-0">Recent Rentals</h3>
                        <a href="{{ route('agent.rentals.active') }}" class="text-primary text-decoration-none">View all</a>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($recentRentals as $rental)
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle p-2 bg-light">
                                        <i class="fas fa-car text-secondary"></i>
                                    </div>
                                    <div class="ms-3 flex-grow-1">
                                        <h6 class="mb-1">{{ $rental->car->brand }} {{ $rental->car->model }}</h6>
                                        <div class="d-flex align-items-center text-muted small">
                                            <i class="fas fa-user me-2"></i>
                                            <span>{{ $rental->user->name }}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge text-white {{ $rental->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($rental->status) }}
                                        </span>
                                        @if($rental->status === 'active')
                                            <form method="POST" action="{{ route('agent.rentals.return', $rental) }}">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-outline-success btn-sm rounded-circle">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-car fa-3x text-secondary mb-3"></i>
                                <p class="text-muted">No recent rentals</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Reservations -->
        <div class="col-lg-6 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3 class="h5 mb-0">Recent Reservations</h3>
                        <a href="{{ route('agent.reservations.pending') }}" class="text-primary text-decoration-none">View all</a>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($recentReservations as $reservation)
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle p-2 bg-light">
                                        <i class="fas fa-calendar text-secondary"></i>
                                    </div>
                                    <div class="ms-3 flex-grow-1">
                                        <h6 class="mb-1">{{ $reservation->car->brand }} {{ $reservation->car->model }}</h6>
                                        <div class="d-flex align-items-center text-muted small">
                                            <i class="fas fa-user me-2"></i>
                                            <span>{{ $reservation->user->name }}</span>
                                        </div>
                                    </div>
                                    <span class="badge text-white bg-warning">Pending</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-4">
                                <i class="fas fa-calendar fa-3x text-secondary mb-3"></i>
                                <p class="text-muted">No pending reservations</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 