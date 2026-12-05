@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('messages.rentals_management') }}</h1>
        <a href="{{ route('admin.rentals.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ __('messages.create_new_rental') }}
        </a>
    </div>


    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.rentals.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">{{ __('messages.status') }}</label>
                    <select name="status" id="status" class="custom-select">
                        <option value="">{{ __('messages.all_statuses') }}</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>{{ __('messages.active') }}</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>{{ __('messages.completed') }}</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>{{ __('messages.cancelled') }}</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label">{{ __('messages.date_from') }}</label>
                    <input type="date" class="form-control" id="date_from" name="date_from" 
                           value="{{ request('date_from') }}">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label">{{ __('messages.date_to') }}</label>
                    <input type="date" class="form-control" id="date_to" name="date_to" 
                           value="{{ request('date_to') }}">
                </div>
                
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">{{ __('messages.filter') }}</button>
                    <a href="{{ route('admin.rentals.index') }}" class="btn btn-secondary">{{ __('messages.clear') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>{{ __('messages.id') }}</th>
                            <th>{{ __('messages.customer') }}</th>
                            <th>{{ __('messages.car') }}</th>
                            <th>{{ __('messages.start_date') }}</th>
                            <th>{{ __('messages.end_date') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.total_amount') }}</th>
                            <th>{{ __('messages.source') }}</th>
                            <th>{{ __('messages.actions') }}</th>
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
                                    <span class="badge text-white bg-{{ $rental->status === 'active' ? 'success' : ($rental->status === 'completed' ? 'info' : 'danger') }}">
                                        {{ __('messages.' . $rental->status) }}
                                    </span>
                                </td>
                                <td>{{ config('app.currency_symbol', '$') }}{{ number_format($rental->total_amount, 2) }}</td>
                                <td>
                                    @if($rental->reservation_id)
                                        <span class="badge bg-info">
                                            <i class="fas fa-calendar-check"></i> 
                                            {{ __('messages.from_reservation') }}
                                            <a href="{{ route('admin.reservations.show', $rental->reservation_id) }}" 
                                               class="text-white" 
                                               title="{{ __('messages.view_reservation') }}">
                                                #{{ $rental->reservation_id }}
                                            </a>
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-plus"></i> 
                                            {{ __('messages.manual_entry') }}
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.rentals.show', $rental) }}" 
                                           class="btn btn-sm btn-info" title="{{ __('messages.view_details') }}">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.rentals.contract', $rental) }}" 
                                           class="btn btn-sm btn-primary" title="{{ __('messages.download_contract') }}">
                                            <i class="fas fa-file-contract"></i>
                                        </a>

                                        @if($rental->status === 'active')
                                            <form action="{{ route('admin.rentals.complete', $rental) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        onclick="return confirm('{{ __('messages.complete_rental_confirm') }}')"
                                                        title="{{ __('messages.mark_as_completed') }}">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.rentals.cancel', $rental) }}" 
                                                  method="POST" 
                                                  class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('{{ __('messages.cancel_rental_confirm') }}')"
                                                        title="{{ __('messages.cancel_rental') }}">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">{{ __('messages.no_rentals_found') }}</td>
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
<!-- </div> -->
@endsection 