@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Reservation Details</h1>
            <div>
                @if($reservation->status === 'pending')
                    <form action="{{ route('admin.reservations.approve', $reservation) }}" 
                          method="POST" 
                          class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success" 
                                onclick="return confirm('Are you sure you want to approve this reservation?')">
                            <i class="fas fa-check"></i> Approve Reservation
                        </button>
                    </form>
                    <form action="{{ route('admin.reservations.cancel', $reservation) }}" 
                          method="POST" 
                          class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('Are you sure you want to cancel this reservation?')">
                            <i class="fas fa-times"></i> Cancel Reservation
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Reservation Details -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Reservation Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Status:</dt>
                                <dd class="col-sm-8">
                                    <span class="badge bg-{{ $reservation->status === 'approved' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </dd>

                                <dt class="col-sm-4">Start Date:</dt>
                                <dd class="col-sm-8">{{ $reservation->start_date->format('Y-m-d') }}</dd>

                                <dt class="col-sm-4">End Date:</dt>
                                <dd class="col-sm-8">{{ $reservation->end_date->format('Y-m-d') }}</dd>

                                <dt class="col-sm-4">Duration:</dt>
                                <dd class="col-sm-8">{{ $reservation->start_date->diffInDays($reservation->end_date) }} days</dd>

                                <dt class="col-sm-4">Total Amount:</dt>
                                <dd class="col-sm-8">${{ number_format($reservation->total_amount, 2) }}</dd>
                            </dl>
                        </div>
                        <div class="col-md-6">
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Created:</dt>
                                <dd class="col-sm-8">{{ $reservation->created_at->format('Y-m-d H:i') }}</dd>

                                <dt class="col-sm-4">Updated:</dt>
                                <dd class="col-sm-8">{{ $reservation->updated_at->format('Y-m-d H:i') }}</dd>

                                @if($reservation->notes)
                                    <dt class="col-sm-4">Notes:</dt>
                                    <dd class="col-sm-8">{{ $reservation->notes }}</dd>
                                @endif
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Details -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Customer Information</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-grow-1">
                            <h6 class="mb-0">{{ $reservation->user->name }}</h6>
                            <small class="text-muted">{{ $reservation->user->email }}</small>
                        </div>
                        <a href="{{ route('admin.users.show', $reservation->user) }}" class="btn btn-sm btn-outline-primary">
                            View Profile
                        </a>
                    </div>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Role:</dt>
                        <dd class="col-sm-8">{{ ucfirst($reservation->user->role->name) }}</dd>

                        <dt class="col-sm-4">Joined:</dt>
                        <dd class="col-sm-8">{{ $reservation->user->created_at->format('Y-m-d') }}</dd>

                        <dt class="col-sm-4">Total Rentals:</dt>
                        <dd class="col-sm-8">{{ $reservation->user->rentals->count() }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Car Details -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Car Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($reservation->car->images->first())
                                <img src="{{ Storage::url($reservation->car->images->first()->path) }}" 
                                     alt="{{ $reservation->car->brand }} {{ $reservation->car->model }}"
                                     class="img-fluid rounded">
                            @else
                                <div class="border rounded p-3 text-center">
                                    <span class="text-muted">No image available</span>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h5>{{ $reservation->car->brand }} {{ $reservation->car->model }}</h5>
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Category:</dt>
                                <dd class="col-sm-8">{{ $reservation->car->category->name }}</dd>

                                <dt class="col-sm-4">Year:</dt>
                                <dd class="col-sm-8">{{ $reservation->car->year }}</dd>

                                <dt class="col-sm-4">License Plate:</dt>
                                <dd class="col-sm-8">{{ $reservation->car->license_plate }}</dd>

                                <dt class="col-sm-4">Daily Rate:</dt>
                                <dd class="col-sm-8">${{ number_format($reservation->car->daily_rate, 2) }}</dd>

                                <dt class="col-sm-4">Status:</dt>
                                <dd class="col-sm-8">
                                    <span class="badge bg-{{ $reservation->car->status === 'available' ? 'success' : ($reservation->car->status === 'rented' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($reservation->car->status) }}
                                    </span>
                                </dd>
                            </dl>
                            <div class="mt-3">
                                <a href="{{ route('admin.cars.show', $reservation->car) }}" class="btn btn-outline-primary">
                                    View Car Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Reservation Timeline</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0">Reservation Created</h6>
                                <small class="text-muted">{{ $reservation->created_at->format('Y-m-d H:i') }}</small>
                            </div>
                        </div>

                        @if($reservation->status !== 'pending')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-{{ $reservation->status === 'approved' ? 'success' : 'danger' }}"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-0">Reservation {{ ucfirst($reservation->status) }}</h6>
                                    <small class="text-muted">{{ $reservation->updated_at->format('Y-m-d H:i') }}</small>
                                </div>
                            </div>
                        @endif

                        @if($reservation->status === 'approved')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-0">Rental Start</h6>
                                    <small class="text-muted">{{ $reservation->start_date->format('Y-m-d') }}</small>
                                </div>
                            </div>

                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-0">Rental End</h6>
                                    <small class="text-muted">{{ $reservation->end_date->format('Y-m-d') }}</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->

<style>
.timeline {
    position: relative;
    padding: 1rem 0;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 0.75rem;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}

.timeline-item {
    position: relative;
    padding-left: 2.5rem;
    padding-bottom: 1.5rem;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 1rem;
    height: 1rem;
    border-radius: 50%;
    border: 2px solid #fff;
}

.timeline-content {
    padding-top: 0.25rem;
}
</style>
@endsection 