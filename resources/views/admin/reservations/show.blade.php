@extends('layouts.app')

@section('content')

<div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">{{ __('messages.reservation_details') }}</h1>
            <div class="btn-group">
                @if($reservation->status === 'pending')
                    <form action="{{ route('admin.reservations.approve', $reservation) }}" 
                          method="POST" 
                          class="d-inline">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success" 
                                onclick="return confirm('{{ __('messages.approve_confirm') }}')">
                            <i class="fas fa-check me-2"></i>{{ __('messages.approve') }}
                        </button>
                    </form>
                    <form action="{{ route('admin.reservations.cancel', $reservation) }}" 
                          method="POST" 
                          class="d-inline ms-2">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger" 
                                onclick="return confirm('{{ __('messages.cancel_confirm') }}')">
                            <i class="fas fa-times me-2"></i>{{ __('messages.cancel') }}
                        </button>
                    </form>
                 
                @elseif($reservation->status === 'confirmed' && $reservation->start_date->isToday())
                    <form action="{{ route('admin.reservations.convert', $reservation) }}" 
                          method="POST" 
                          class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary" 
                                onclick="return confirm('{{ __('messages.convert_rental_confirm') }}')">
                            <i class="fas fa-exchange-alt me-2"></i>{{ __('messages.convert_to_rental') }}
                        </button>
                    </form>
                @endif
                <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary ms-2">
                    <i class="fas fa-arrow-left me-2"></i>{{ __('messages.back_to_list') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <!-- Reservation Info -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0">{{ __('messages.reservation_information') }}</h5>
                    <span class="badge bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'danger') }}">
                        {{ ucfirst($reservation->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <!-- Dates and Locations -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">{{ __('messages.rental_period') }}</h6>
                            <div class="d-flex align-items-center mb-2">
                                <i class="far fa-calendar-alt text-primary me-2"></i>
                                <div>
                                    <div>{{ __('messages.pick_up_date') }}: {{ $reservation->start_date->format('M d, Y') }}</div>
                                    <div>{{ __('messages.return_date') }}: {{ $reservation->end_date->format('M d, Y') }}</div>
                                </div>
                            </div>
                            <div class="text-muted">
                                {{ __('messages.duration') }}: {{ $reservation->start_date->diffInDays($reservation->end_date) }} {{ __('messages.days') }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted mb-3">{{ __('messages.locations') }}</h6>
                            <div class="d-flex align-items-start mb-2">
                                <i class="fas fa-map-marker-alt text-success me-2 mt-1"></i>
                                <div>
                                    <div class="fw-medium">{{ __('messages.pickup_location') }}</div>
                                    <div class="text-muted">{{ $reservation->pickup_location }}</div>
                                </div>
                            </div>
                            <div class="d-flex align-items-start">
                                <i class="fas fa-map-marker-alt text-danger me-2 mt-1"></i>
                                <div>
                                    <div class="fw-medium">{{ __('messages.dropoff_location') }}</div>
                                    <div class="text-muted">{{ $reservation->dropoff_location }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Car Details -->
                    <div class="mb-4">
                        <h6 class="text-muted mb-3">{{ __('messages.vehicle_information') }}</h6>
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
                                    <dt class="col-sm-4">{{ __('messages.license_plate') }}:</dt>
                                    <dd class="col-sm-8">{{ $reservation->car->license_plate }}</dd>
                                    
                                    <dt class="col-sm-4">{{ __('messages.daily_rate') }}:</dt>
                                    <dd class="col-sm-8">${{ number_format($reservation->car->daily_rate, 2) }}</dd>
                                    
                                    <dt class="col-sm-4">{{ __('messages.total_amount') }}:</dt>
                                    <dd class="col-sm-8">${{ number_format($reservation->total_amount, 2) }}</dd>
                                </dl>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Notes -->
                    @if($reservation->notes)
                        <div class="mb-4">
                            <h6 class="text-muted mb-3">{{ __('messages.additional_notes') }}</h6>
                            <div class="bg-light p-3 rounded">
                                {{ $reservation->notes }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Customer Information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">{{ __('messages.customer_information') }}</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="flex-shrink-0">
                            <div class="avatar-initial rounded-circle bg-primary text-white">
                                {{ substr($reservation->user->name, 0, 1) }}
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0">{{ $reservation->user->name }}</h6>
                            <small class="text-muted">{{ __('messages.customer_since') }} {{ $reservation->user->created_at->format('M Y') }}</small>
                        </div>
                    </div>
                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('messages.email') }}:</dt>
                        <dd class="col-sm-8">
                            <a href="mailto:{{ $reservation->user->email }}">{{ $reservation->user->email }}</a>
                        </dd>

                        <dt class="col-sm-4">{{ __('messages.phone') }}:</dt>
                        <dd class="col-sm-8">{{ $reservation->user->phone ?? __('messages.not_provided') }}</dd>

                        <dt class="col-sm-4">{{ __('messages.address') }}:</dt>
                        <dd class="col-sm-8">{{ $reservation->user->address ?? __('messages.not_provided') }}</dd>
                    </dl>
                </div>
            </div>

            <!-- Reservation Timeline -->
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">{{ __('messages.reservation_timeline') }}</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item {{ $reservation->status != 'cancelled' ? 'done' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0">{{ __('messages.reservation_created') }}</h6>
                                <small class="text-muted">{{ $reservation->created_at->format('M d, Y h:i A') }}</small>
                            </div>
                        </div>
                        <div class="timeline-item {{ $reservation->status == 'confirmed' ? 'done' : '' }}">
                            <div class="timeline-marker"></div>
                            <div class="timeline-content">
                                <h6 class="mb-0">{{ __('messages.confirmation') }}</h6>
                                <small class="text-muted">
                                    @if($reservation->status == 'confirmed')
                                        {{ $reservation->updated_at->format('M d, Y h:i A') }}
                                    @else
                                        {{ __('messages.pending_approval') }}
                                    @endif
                                </small>
                            </div>
                        </div>
                        @if($reservation->status == 'cancelled')
                            <div class="timeline-item done">
                                <div class="timeline-marker bg-danger"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-0">{{ __('messages.cancelled') }}</h6>
                                    <small class="text-muted">{{ $reservation->updated_at->format('M d, Y h:i A') }}</small>
                                </div>
                            </div>
                        @endif
                    </div>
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

.avatar-initial {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    font-weight: 500;
}
</style>
@endpush

@endsection 