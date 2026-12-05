@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="h3 mb-0">{{ __('messages.reservations_management') }}</h1>
            <div class="btn-group">
                <a href="{{ route('admin.reservations.export') }}" class="btn btn-outline-primary">
                    <i class="fas fa-download me-2"></i>{{ __('messages.export') }}
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.reservations.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">{{ __('messages.status') }}</label>
                    <select name="status" id="status" class="custom-select">
                        <option value="">{{ __('messages.all_statuses') }}</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>{{ __('messages.pending') }}</option>
                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>{{ __('messages.confirmed') }}</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('messages.cancelled') }}</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                        <option value="converted" {{ request('status') === 'converted' ? 'selected' : '' }}>{{ __('messages.converted') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="date_range" class="form-label">{{ __('messages.date_range') }}</label>
                    <select name="date_range" id="date_range" class="custom-select">
                        <option value="">{{ __('messages.all_time') }}</option>
                        <option value="today" {{ request('date_range') === 'today' ? 'selected' : '' }}>{{ __('messages.today') }}</option>
                        <option value="week" {{ request('date_range') === 'week' ? 'selected' : '' }}>{{ __('messages.this_week') }}</option>
                        <option value="month" {{ request('date_range') === 'month' ? 'selected' : '' }}>{{ __('messages.this_month') }}</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="search" class="form-label">{{ __('messages.search') }}</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="{{ __('messages.search_placeholder') }}"
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter me-2"></i>{{ __('messages.apply_filters') }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Reservations Table -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>{{ __('messages.id') }}</th>
                        <th>{{ __('messages.customer') }}</th>
                        <th>{{ __('messages.car') }}</th>
                        <th>{{ __('messages.dates') }}</th>
                        <th>{{ __('messages.locations') }}</th>
                        <th>{{ __('messages.amount') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.created') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $reservation)
                        <tr>
                            <td>
                                <a href="{{ route('admin.reservations.show', $reservation) }}" 
                                   class="text-decoration-none">
                                    #{{ $reservation->id }}
                                </a>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-initial rounded-circle bg-primary text-white me-2">
                                        {{ substr($reservation->user->name, 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="fw-medium">{{ $reservation->user->name }}</div>
                                        <div class="small text-muted">{{ $reservation->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($reservation->car->images->first())
                                        <img src="{{ Storage::url($reservation->car->images->first()->path) }}" 
                                             alt="{{ $reservation->car->brand }}"
                                             class="rounded me-2"
                                             style="width: 40px; height: 40px; object-fit: cover;">
                                    @endif
                                    <div>
                                        <div class="fw-medium">{{ $reservation->car->brand }} {{ $reservation->car->model }}</div>
                                        <div class="small text-muted">{{ $reservation->car->license_plate }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div><i class="far fa-calendar me-1"></i> {{ $reservation->start_date->format('M d, Y') }}</div>
                                    <div><i class="far fa-calendar-check me-1"></i> {{ $reservation->end_date->format('M d, Y') }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <div><i class="fas fa-map-marker-alt text-success me-1"></i> {{ Str::limit($reservation->pickup_location, 20) }}</div>
                                    <div><i class="fas fa-map-marker-alt text-danger me-1"></i> {{ Str::limit($reservation->dropoff_location, 20) }}</div>
                                </div>
                            </td>
                            <td>${{ number_format($reservation->total_amount, 2) }}</td>
                            <td>
                                <span class="badge text-white  bg-{{ $reservation->status === 'confirmed' ? 'success' : ($reservation->status === 'pending' ? 'warning' : 'danger') }}">
                                    {{ __('messages.' . $reservation->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="small text-muted">
                                    {{ $reservation->created_at->format('M d, Y') }}
                                    <br>
                                    {{ $reservation->created_at->format('h:i A') }}
                                </div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('admin.reservations.show', $reservation) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($reservation->status === 'pending')
                                        <form action="{{ route('admin.reservations.approve', $reservation) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-success" 
                                                    onclick="return confirm('{{ __('messages.approve_reservation_confirm') }}')">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.reservations.cancel', $reservation) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('{{ __('messages.cancel_reservation_confirm') }}')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if($reservation->status === 'confirmed' && $reservation->start_date->isToday())
                                        <form action="{{ route('admin.reservations.convert', $reservation) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')  
                                            <button type="submit"       
                                                    class="btn btn-sm btn-outline-success" 
                                                    onclick="return confirm('{{ __('messages.convert_reservation_confirm') }}')">
                                                <i class="fas fa-exchange-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4">
                                <div class="text-muted">{{ __('messages.no_reservations_found') }}</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($reservations->hasPages())
            <div class="card-footer bg-white">
                {{ $reservations->links() }}
            </div>
        @endif
    </div>
</div>


@endsection 
@section('styles')
<style>
.avatar-initial {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    font-weight: 500;
}
</style>
@endsection