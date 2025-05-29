@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>User Profile: {{ $user->name }}</h1>
            <div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Details -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">User Details</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">Name:</dt>
                        <dd class="col-sm-8">{{ $user->name }}</dd>

                        <dt class="col-sm-4">Email:</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>

                        <dt class="col-sm-4">Role:</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-primary">{{ ucfirst($user->role->name) }}</span>
                        </dd>

                        <dt class="col-sm-4">Joined:</dt>
                        <dd class="col-sm-8">{{ $user->created_at->format('Y-m-d') }}</dd>

                        <dt class="col-sm-4">Status:</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-{{ $user->email_verified_at ? 'success' : 'warning' }}">
                                {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <!-- Activity Summary -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Activity Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center">
                                <h6>Total Rentals</h6>
                                <h3>{{ $user->rentals->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center">
                                <h6>Active Rentals</h6>
                                <h3>{{ $user->rentals->where('status', 'active')->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center">
                                <h6>Reviews</h6>
                                <h3>{{ $user->reviews->count() }}</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Rental History -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Rental History</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Car</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($user->rentals->sortByDesc('created_at') as $rental)
                                    <tr>
                                        <td>{{ $rental->car->brand }} {{ $rental->car->model }}</td>
                                        <td>{{ $rental->start_date->format('Y-m-d') }}</td>
                                        <td>{{ $rental->end_date->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $rental->status === 'active' ? 'success' : ($rental->status === 'pending' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($rental->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">No rental history found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Reviews</h5>
                </div>
                <div class="card-body">
                    @forelse($user->reviews->sortByDesc('created_at') as $review)
                        <div class="border-bottom mb-3 pb-3">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6>{{ $review->car->brand }} {{ $review->car->model }}</h6>
                                    <p class="mb-1">{{ $review->comment }}</p>
                                    <div class="text-warning">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                                <small class="text-muted">{{ $review->created_at->format('Y-m-d') }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-center mb-0">No reviews found</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->
@endsection 