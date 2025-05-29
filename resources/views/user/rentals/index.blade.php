@extends('layouts.user.app')

@section('content')
<!-- <div class="container"> -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1>My Rentals</h1>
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
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rentals as $rental)
                            <tr>
                                <td>{{ $rental->id }}</td>
                                <td>
                                    <a href="{{ route('admin.users.show', $rental->user) }}">
                                        {{ $rental->user->name }}
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('admin.cars.show', $rental->car) }}">
                                        {{ $rental->car->brand }} {{ $rental->car->model }}
                                    </a>
                                </td>
                                <td>{{ $rental->start_date->format('Y-m-d') }}</td>
                                <td>{{ $rental->end_date->format('Y-m-d') }}</td>
                                <td>
                                    <span class="badge bg-{{ $rental->status === 'active' ? 'success' : ($rental->status === 'completed' ? 'info' : 'danger') }}">
                                        {{ ucfirst($rental->status) }}
                                    </span>
                                </td>
                                <td>${{ number_format($rental->total_amount, 2) }}</td>
                           
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No rentals found.</td>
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