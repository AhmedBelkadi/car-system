@extends('layouts.user.app')

@section('content')
@include('layouts.user.header', ['title' => __('messages.my_profile'), 'breadcrumb' => __('messages.profile')])

<div class="container py-5">
    <div class="row">
        <div class="col-md-12">


            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ __('messages.profile_information') }}</h5>
                    <a href="{{ route('user.profile.edit') }}" class="btn btn-light btn-sm">
                        <i class="fa fa-edit"></i> {{ __('messages.edit_profile') }}
                    </a>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="profile-image-container">
                                <div class="profile-image">
                                    <span class="initials">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-9">
                            <dl class="row mb-0">
                                <dt class="col-sm-3">{{ __('messages.name') }}</dt>
                                <dd class="col-sm-9">{{ auth()->user()->name }}</dd>

                                <dt class="col-sm-3">{{ __('messages.email') }}</dt>
                                <dd class="col-sm-9">{{ auth()->user()->email }}</dd>

                                <dt class="col-sm-3">{{ __('messages.phone') }}</dt>
                                <dd class="col-sm-9">{{ auth()->user()->phone ?? 'Not provided' }}</dd>

                                <dt class="col-sm-3">{{ __('messages.address') }}</dt>
                                <dd class="col-sm-9">{{ auth()->user()->address ?? 'Not provided' }}</dd>

                                <dt class="col-sm-3">{{ __('messages.member_since') }}</dt>
                                <dd class="col-sm-9">{{ auth()->user()->created_at->format('F d, Y') }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card shadow-sm mt-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ __('messages.recent_activity') }}</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @forelse(auth()->user()->reservations()->latest()->take(5)->get() as $reservation)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ __('messages.reserved') }} {{ $reservation->car->name }}</h6>
                                    <small>{{ $reservation->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1">
                                    {{ __('messages.from') }} {{ $reservation->start_date->format('M d, Y') }} 
                                    {{ __('messages.to') }} {{ $reservation->end_date->format('M d, Y') }}
                                </p>
                                <small class="text-muted">
                                    {{ __('messages.status') }}: 
                                    <span class="badge text-white bg-{{ $reservation->status === 'pending' ? 'warning' : ($reservation->status === 'confirmed' ? 'success' : 'danger') }}">
                                        {{ __('messages.' . $reservation->status) }}
                                    </span>
                                </small>
                            </div>
                        @empty
                            <div class="text-center py-3">
                                <p class="text-muted mb-0">{{ __('messages.no_recent_activity') }}</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    .profile-image-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 1rem;
    }
    .profile-image {
        width: 100px;
        height: 100px;
        background-color: #007bff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .profile-image .initials {
        color: white;
        font-size: 2.5rem;
        font-weight: bold;
        text-transform: uppercase;
    }
    .card {
        border: none;
        border-radius: 10px;
    }
    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }
    .list-group-item {
        border-left: none;
        border-right: none;
    }
    .list-group-item:first-child {
        border-top: none;
    }
    .list-group-item:last-child {
        border-bottom: none;
    }
</style>
@endsection 