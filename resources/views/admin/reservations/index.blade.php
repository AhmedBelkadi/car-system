@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="mb-0">Reservations</h1>
        
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('filterForm').reset()">
                <i class="fas fa-sync-alt"></i> Reset Filters
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filters -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-filter"></i> Filters
            </h5>
        </div>
        <div class="card-body">
            <form id="filterForm" action="{{ route('admin.reservations.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="custom-select">
                        <option value="">All Statuses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                            <i class="fas fa-clock"></i> Pending
                        </option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>
                            <i class="fas fa-check"></i> Approved
                        </option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>
                            <i class="fas fa-times"></i> Cancelled
                        </option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label">Start Date</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                        <input type="date" class="form-control" id="date_from" name="date_from" 
                               value="{{ request('date_from') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">End Date</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                        <input type="date" class="form-control" id="date_to" name="date_to" 
                               value="{{ request('date_to') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="search" class="form-label">Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Search customer or car..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-12 w-100 mt-2">
                    <button type="submit" class="btn btn-primary w-100 mb-2 rounded-lg">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                    <a href="{{ route('admin.reservations.index') }}" class="btn btn-secondary w-100 rounded-lg">
                        <i class="fas fa-times"></i> Clear
                    </a>
                </div>
            </form>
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
                                            <form action="{{ route('admin.reservations.approve', $reservation) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-outline-success" 
                                                        onclick="return confirm('Are you sure you want to approve this reservation?')">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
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
<!-- </div> -->
@endsection 