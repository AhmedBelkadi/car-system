@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Pending Reservations</h1>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Car</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Total</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $reservation)
                            <tr>
                                <td>{{ $reservation->id }}</td>
                                <td>{{ $reservation->user->name }}</td>
                                <td>
                                    {{ $reservation->car->brand }} {{ $reservation->car->model }}
                                    <br>
                                    <small class="text-muted">{{ $reservation->car->license_plate }}</small>
                                </td>
                                <td>{{ $reservation->start_date->format('Y-m-d') }}</td>
                                <td>{{ $reservation->end_date->format('Y-m-d') }}</td>
                                <td>${{ number_format($reservation->total_amount, 2) }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('agent.rentals.create', ['reservation_id' => $reservation->id]) }}" 
                                           class="btn btn-sm btn-success"
                                           title="Start Rental">
                                            <i class="fas fa-key"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-sm btn-info"
                                                data-bs-toggle="modal"
                                                data-bs-target="#reservationModal{{ $reservation->id }}"
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>

                                    <!-- Reservation Details Modal -->
                                    <div class="modal fade" id="reservationModal{{ $reservation->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Reservation Details</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <dl class="row mb-0">
                                                        <dt class="col-sm-4">Customer:</dt>
                                                        <dd class="col-sm-8">{{ $reservation->user->name }}</dd>

                                                        <dt class="col-sm-4">Email:</dt>
                                                        <dd class="col-sm-8">{{ $reservation->user->email }}</dd>

                                                        <dt class="col-sm-4">Car:</dt>
                                                        <dd class="col-sm-8">{{ $reservation->car->brand }} {{ $reservation->car->model }}</dd>

                                                        <dt class="col-sm-4">License Plate:</dt>
                                                        <dd class="col-sm-8">{{ $reservation->car->license_plate }}</dd>

                                                        <dt class="col-sm-4">Duration:</dt>
                                                        <dd class="col-sm-8">{{ $reservation->start_date->diffInDays($reservation->end_date) }} days</dd>

                                                        <dt class="col-sm-4">Daily Rate:</dt>
                                                        <dd class="col-sm-8">${{ number_format($reservation->car->daily_rate, 2) }}</dd>

                                                        <dt class="col-sm-4">Total Amount:</dt>
                                                        <dd class="col-sm-8">${{ number_format($reservation->total_amount, 2) }}</dd>

                                                        @if($reservation->notes)
                                                            <dt class="col-sm-4">Notes:</dt>
                                                            <dd class="col-sm-8">{{ $reservation->notes }}</dd>
                                                        @endif
                                                    </dl>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <a href="{{ route('agent.rentals.create', ['reservation_id' => $reservation->id]) }}" 
                                                       class="btn btn-primary">
                                                        Start Rental
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No pending reservations found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $reservations->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 