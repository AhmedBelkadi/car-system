@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h2">{{ __('messages.rental_details') }} #{{ $rental->id }}</h1>
        </div>
        <div class="col-md-4 text-end">
            <div class="dropdown d-inline-block">
                <button class="btn btn-primary dropdown-toggle" type="button" id="downloadContract" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-download me-2"></i>{{ __('messages.download_contract') }}
                </button>
                <ul class="dropdown-menu" aria-labelledby="downloadContract">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.rentals.contract', ['rental' => $rental, 'language' => 'en']) }}">
                            <i class="fas fa-file-pdf me-2"></i>{{ __('messages.english_version') }}
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.rentals.contract', ['rental' => $rental, 'language' => 'fr']) }}">
                            <i class="fas fa-file-pdf me-2"></i>{{ __('messages.french_version') }}
                        </a>
                    </li>
                </ul>
            </div>
            <a href="{{ route('admin.rentals.index') }}" class="btn btn-secondary ms-2">
                <i class="fas fa-arrow-left me-2"></i>{{ __('messages.back_to_list') }}
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">{{ __('messages.customer_information') }}</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('messages.name') }}</dt>
                        <dd class="col-sm-8">{{ $rental->user->name }}</dd>

                        <dt class="col-sm-4">{{ __('messages.email') }}</dt>
                        <dd class="col-sm-8">{{ $rental->user->email }}</dd>

                        <dt class="col-sm-4">{{ __('messages.phone') }}</dt>
                        <dd class="col-sm-8">{{ $rental->user->phone ?? 'N/A' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">{{ __('messages.vehicle_information') }}</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('messages.car') }}</dt>
                        <dd class="col-sm-8">{{ $rental->car->brand }} {{ $rental->car->model }}</dd>

                        <dt class="col-sm-4">{{ __('messages.car_year') }}</dt>
                        <dd class="col-sm-8">{{ $rental->car->year }}</dd>

                        <dt class="col-sm-4">{{ __('messages.license_plate') }}</dt>
                        <dd class="col-sm-8">{{ $rental->car->license_plate }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">{{ __('messages.rental_information') }}</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('messages.start_date') }}</dt>
                        <dd class="col-sm-8">{{ $rental->start_date->format('M d, Y') }}</dd>

                        <dt class="col-sm-4">{{ __('messages.end_date') }}</dt>
                        <dd class="col-sm-8">{{ $rental->end_date->format('M d, Y') }}</dd>

                        <dt class="col-sm-4">{{ __('messages.duration') }}</dt>
                        <dd class="col-sm-8">{{ $rental->start_date->diffInDays($rental->end_date) }} {{ __('messages.days') }}</dd>

                        <dt class="col-sm-4">{{ __('messages.status') }}</dt>
                        <dd class="col-sm-8">
                            <span class="badge text-white bg-{{ $rental->status === 'active' ? 'success' : ($rental->status === 'completed' ? 'info' : 'danger') }}">
                                {{ __('messages.' . $rental->status) }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">{{ __('messages.payment_information') }}</h3>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">{{ __('messages.daily_rate') }}</dt>
                        <dd class="col-sm-8">${{ number_format($rental->car->daily_rate, 2) }}</dd>

                        <dt class="col-sm-4">{{ __('messages.total_amount') }}</dt>
                        <dd class="col-sm-8">${{ number_format($rental->total_amount, 2) }}</dd>

                        <dt class="col-sm-4">{{ __('messages.payment_status') }}</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-{{ $rental->payment_status === 'paid' ? 'success' : 'warning' }}">
                                {{ __('messages.' . $rental->payment_status) }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 