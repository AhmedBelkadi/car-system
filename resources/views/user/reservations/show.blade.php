@extends('layouts.user.app')

@section('content')
@include('layouts.user.header', ['title' => 'Reservation Details', 'breadcrumb' => 'Reservation Details'])

<div class="container py-5">
    <div class="row">
        <!-- Reservation Details -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Reservation #{{ $reservation->id }}</h5>
                    <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'danger') }}">
                        {{ ucfirst($reservation->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <!-- Dates and Status -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Rental Period</h6>
                            <div class="d-flex align-items-center mb-2">
                                <i class="far fa-calendar-alt text-primary me-2"></i>
                                <div>
                                    <div>Start: {{ $reservation->start_date->format('M d, Y') }}</div>
                                    <div>End: {{ $reservation->end_date->format('M d, Y') }}</div>
                                </div>
                            </div>
                            <div class="text-muted">
                                Duration: {{ $reservation->start_date->diffInDays($reservation->end_date) }} days
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">Locations</h6>
                            <div class="d-flex align-items-start mb-2">
                                <i class="fas fa-map-marker-alt text-success me-2 mt-1"></i>
                                <div>
                                    <div class="fw-medium">Pickup Location</div>
                                    <div class="text-muted">{{ $reservation->pickup_location }}</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <i class="fas fa-map-marker-alt text-danger me-2 mt-1"></i>
                                <div>
                                    <div class="fw-medium">Dropoff Location</div>
                                    <div class="text-muted">{{ $reservation->dropoff_location }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Car Details -->
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">Vehicle Information</h6>
                        <div class="row">
                            <div class="col-md-4">
                                @if($reservation->car->images->first())
                                    <img src="{{ Storage::url($reservation->car->images->first()->path) }}" 
                                         alt="{{ $reservation->car->brand }} {{ $reservation->car->model }}"
                                         class="img-fluid rounded">
                                @endif
                            </div>
                            <div class="col-md-8">
                                <h5>{{ $reservation->car->brand }} {{ $reservation->car->model }}</h5>
                                <p class="text-muted">{{ $reservation->car->category->name }} • {{ $reservation->car->year }}</p>
                                <dl class="row mb-0">
                                    <dt class="col-sm-4">License Plate:</dt>
                                    <dd class="col-sm-8">{{ $reservation->car->license_plate }}</dd>
                                    
                                    <dt class="col-sm-4">Daily Rate:</dt>
                                    <dd class="col-sm-8">${{ number_format($reservation->car->daily_rate, 2) }}</dd>
                                    
                                    <dt class="col-sm-4">Total Amount:</dt>
                                    <dd class="col-sm-8">${{ number_format($reservation->total_amount, 2) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Notes -->
                    @if($reservation->notes)
                        <div class="mb-4">
                            <h6 class="text-muted mb-3">Additional Notes</h6>
                            <div class="bg-light p-3 rounded">
                                {{ $reservation->notes }}
                            </div>
                        </div>
                    @endif

                    <!-- Actions -->
                    <div class="mt-4 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('user.reservations.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Reservations
                            </a>
                            @if($reservation->status === 'pending')
                                <form action="{{ route('user.reservations.cancel', $reservation) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Are you sure you want to cancel this reservation?');">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-times me-2"></i>Cancel Reservation
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Reservation Status Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="card-title">Reservation Status</h6>
                    <div class="timeline">
                        <div class="timeline-item {{ $reservation->status != 'cancelled' ? 'done' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0">Reservation Created</h6>
                                <small class="text-muted">{{ $reservation->created_at->format('M d, Y h:i A') }}</small>
                            </div>
                        </div>
                        <div class="timeline-item {{ $reservation->status == 'confirmed' ? 'done' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0">Confirmation</h6>
                                <small class="text-muted">
                                    @if($reservation->status == 'confirmed')
                                        {{ $reservation->updated_at->format('M d, Y h:i A') }}
                                    @else
                                        Pending approval
                                    @endif
                                </small>
                            </div>
                        </div>
                        @if($reservation->status == 'cancelled')
                            <div class="timeline-item done">
                                <div class="timeline-marker bg-danger"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-0">Cancelled</h6>
                                    <small class="text-muted">{{ $reservation->updated_at->format('M d, Y h:i A') }}</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Need Help Card -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="card-title">Need Help?</h6>
                    <p class="card-text">If you have any questions about your reservation, please don't hesitate to contact us.</p>
                    <a href="{{ route('contact.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-envelope me-2"></i>Contact Support
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.timeline {
    position: relative;
    padding: 0;
    list-style: none;
}

.timeline:before {
    content: '';
    position: absolute;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
    left: 6px;
    margin-left: 0;
}

.timeline-item {
    position: relative;
    padding-left: 30px;
    padding-bottom: 20px;
}

.timeline-item:last-child {
    padding-bottom: 0;
}

.timeline-marker {
    position: absolute;
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 2px solid #e9ecef;
    background: #fff;
    left: 0;
    top: 4px;
}

.timeline-item.done .timeline-marker {
    border-color: #28a745;
    background: #28a745;
}

.timeline-content {
    padding-bottom: 10px;
}

.timeline-item:last-child .timeline-content {
    padding-bottom: 0;
}
</style>
@endpush

@endsection 