@extends('layouts.user.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="mb-0">Reservations</h1>
        
        </div>
    
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col">
                    <h5 class="mb-0">All Reservations</h5>
                </div>
                <div class="col-auto">
                    <span class="text-muted">Total: {{ $reservations->total() }}</span>
                </div>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Customer</th>
                            <th>Car</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                            <th class="text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $reservation)
                            <tr>
                                <td class="ps-3">
                                    <span class="fw-medium">#{{ $reservation->id }}</span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.users.show', $reservation->user) }}" class="text-decoration-none">
                                       
                                                <span class="fw-medium">{{ $reservation->user->name }}</span>
                        
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.cars.show', $reservation->car) }}" class="text-decoration-none">
                                        {{ $reservation->car->name }}
                                    </a>
                                </td>
                                <td>
                                   {{ $reservation->start_date->format('M d, Y') }}
                                </td>
                                <td>
                                   {{ $reservation->end_date->format('M d, Y') }}
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $statusIcons = [
                                            'pending' => 'clock',
                                            'approved' => 'check-circle',
                                            'cancelled' => 'times-circle'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$reservation->status] }}-subtle 
                                                 text-{{ $statusColors[$reservation->status] }} px-2 py-1">
                                        <i class="fas fa-{{ $statusIcons[$reservation->status] }} me-1"></i>
                                        {{ ucfirst($reservation->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <span class="fw-medium">${{ number_format($reservation->total_amount, 2) }}</span>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="btn-group">
                                        <a href="{{ route('admin.reservations.show', $reservation) }}" 
                                           class="btn btn-sm btn-outline-secondary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($reservation->status === 'pending')
                                        
                                            <form action="{{ route('admin.reservations.cancel', $reservation) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Are you sure you want to cancel this reservation?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-2x mb-3"></i>
                                        <p class="mb-0">No reservations found</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($reservations->hasPages())
            <div class="card-footer bg-white">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Showing {{ $reservations->firstItem() }} to {{ $reservations->lastItem() }} 
                        of {{ $reservations->total() }} reservations
                    </div>
                    {{ $reservations->links() }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection 