@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>{{ __('messages.user_profile') }}: {{ $user->name }}</h1>
            <div>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> {{ __('messages.back_to_list') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- User Details -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('messages.user_details') }}</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('messages.name') }}:</dt>
                        <dd class="col-sm-8">{{ $user->name }}</dd>

                        <dt class="col-sm-4">{{ __('messages.email') }}:</dt>
                        <dd class="col-sm-8">{{ $user->email }}</dd>

                        <dt class="col-sm-4">{{ __('messages.role') }}:</dt>
                        <dd class="col-sm-8">
                            <span class="badge text-white bg-primary">{{ ucfirst($user->role->name) }}</span>
                        </dd>

                        <dt class="col-sm-4">{{ __('messages.joined') }}:</dt>
                        <dd class="col-sm-8">{{ $user->created_at->format('Y-m-d') }}</dd>                       
                    </dl>
                </div>
            </div>
        </div>

        <!-- Activity Summary -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('messages.activity_summary') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center">
                                <h6>{{ __('messages.total_rentals') }}</h6>
                                <h3>{{ $user->rentals->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center">
                                <h6>{{ __('messages.active_rentals') }}</h6>
                                <h3>{{ $user->rentals->where('status', 'active')->count() }}</h3>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center">
                                <h6>{{ __('messages.reviews') }}</h6>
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
                    <h5 class="card-title mb-0">{{ __('messages.rental_history') }}</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.car') }}</th>
                                    <th>{{ __('messages.start_date') }}</th>
                                    <th>{{ __('messages.end_date') }}</th>
                                    <th>{{ __('messages.status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($user->rentals->sortByDesc('created_at') as $rental)
                                    <tr>
                                        <td>{{ $rental->car->name }}</td>
                                        <td>{{ $rental->start_date->format('Y-m-d') }}</td>
                                        <td>{{ $rental->end_date->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="badge text-white bg-{{ $rental->status === 'active' ? 'success' : ($rental->status === 'pending' ? 'warning' : 'secondary') }}">
                                                {{ __('messages.' . $rental->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">{{ __('messages.no_rental_history') }}</td>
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
                    <h5 class="card-title mb-0">{{ __('messages.reviews') }}</h5>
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
                        <p class="text-center mb-0">{{ __('messages.no_reviews_found') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->
@endsection 