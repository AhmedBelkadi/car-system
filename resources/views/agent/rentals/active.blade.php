@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Active Rentals</h1>
        <a href="{{ route('agent.rentals.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Start New Rental
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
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
                        @forelse($rentals as $rental)
                            <tr>
                                <td>{{ $rental->id }}</td>
                                <td>
                                    {{ $rental->user->name }}
                                    <br>
                                    <small class="text-muted">{{ $rental->user->email }}</small>
                                </td>
                                <td>
                                    {{ $rental->car->brand }} {{ $rental->car->model }}
                                    <br>
                                    <small class="text-muted">{{ $rental->car->license_plate }}</small>
                                </td>
                                <td>{{ $rental->start_date->format('Y-m-d') }}</td>
                                <td>
                                    {{ $rental->end_date->format('Y-m-d') }}
                                    @if($rental->end_date->isPast())
                                        <br>
                                        <span class="badge bg-danger">Overdue</span>
                                    @endif
                                </td>
                                <td>${{ number_format($rental->total_amount, 2) }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" 
                                                class="btn btn-sm btn-info"
                                                data-bs-toggle="modal"
                                                data-bs-target="#rentalModal{{ $rental->id }}"
                                                title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <form action="{{ route('agent.rentals.return', $rental) }}" 
                                              method="POST" 
                                              class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-warning"
                                                    onclick="return confirm('Are you sure you want to mark this rental as returned?')"
                                                    title="Mark as Returned">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Rental Details Modal -->
                                    <div class="modal fade" id="rentalModal{{ $rental->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Rental Details #{{ $rental->id }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <dl class="row mb-0">
                                                        <dt class="col-sm-4">Customer:</dt>
                                                        <dd class="col-sm-8">{{ $rental->user->name }}</dd>

                                                        <dt class="col-sm-4">Email:</dt>
                                                        <dd class="col-sm-8">{{ $rental->user->email }}</dd>

                                                        <dt class="col-sm-4">Car:</dt>
                                                        <dd class="col-sm-8">{{ $rental->car->brand }} {{ $rental->car->model }}</dd>

                                                        <dt class="col-sm-4">License Plate:</dt>
                                                        <dd class="col-sm-8">{{ $rental->car->license_plate }}</dd>

                                                        <dt class="col-sm-4">Start Date:</dt>
                                                        <dd class="col-sm-8">{{ $rental->start_date->format('Y-m-d') }}</dd>

                                                        <dt class="col-sm-4">End Date:</dt>
                                                        <dd class="col-sm-8">{{ $rental->end_date->format('Y-m-d') }}</dd>

                                                        <dt class="col-sm-4">Duration:</dt>
                                                        <dd class="col-sm-8">{{ $rental->start_date->diffInDays($rental->end_date) }} days</dd>

                                                        <dt class="col-sm-4">Daily Rate:</dt>
                                                        <dd class="col-sm-8">${{ number_format($rental->car->daily_rate, 2) }}</dd>

                                                        <dt class="col-sm-4">Total Amount:</dt>
                                                        <dd class="col-sm-8">${{ number_format($rental->total_amount, 2) }}</dd>

                                                        <dt class="col-sm-4">Pickup Location:</dt>
                                                        <dd class="col-sm-8">{{ $rental->pickup_location }}</dd>

                                                        <dt class="col-sm-4">Return Location:</dt>
                                                        <dd class="col-sm-8">{{ $rental->return_location }}</dd>

                                                        @if($rental->notes)
                                                            <dt class="col-sm-4">Notes:</dt>
                                                            <dd class="col-sm-8">{{ $rental->notes }}</dd>
                                                        @endif
                                                    </dl>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                    <form action="{{ route('agent.rentals.return', $rental) }}" 
                                                          method="POST" 
                                                          class="d-inline">
                                                        @csrf
                                                        @method('PUT')
                                                        <button type="submit" 
                                                                class="btn btn-warning"
                                                                onclick="return confirm('Are you sure you want to mark this rental as returned?')">
                                                            Mark as Returned
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No active rentals found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $rentals->links() }}
            </div>
        </div>
    </div>
</div>
@endsection 