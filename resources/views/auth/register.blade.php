@extends('layouts.app-auth')

@section('content')
<div class="min-vh-100 d-flex align-items-center py-5" >
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-white text-center p-4 border-0">
                        <h2 class="font-weight-bold mb-2">{{ __('messages.create_account_emoji') }}</h2>
                        <p class="text-muted mb-0">{{ __('messages.join_us_message') }}</p>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="name" class="form-label small fw-bold">{{ __('messages.full_name') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-user text-muted"></i>
                                        </span>
                                        <input id="name" type="text"
                                               class="form-control border-start-0 @error('name') is-invalid @enderror"
                                               name="name" value="{{ old('name') }}"
                                               placeholder="{{ __('messages.enter_full_name') }}"
                                               required autocomplete="name" autofocus>
                                    </div>
                                    @error('name')
                                        <span class="invalid-feedback d-block mt-1" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label small fw-bold">{{ __('messages.email') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-envelope text-muted"></i>
                                        </span>
                                        <input id="email" type="email"
                                               class="form-control border-start-0 @error('email') is-invalid @enderror"
                                               name="email" value="{{ old('email') }}"
                                               placeholder="{{ __('messages.enter_email') }}"
                                               required autocomplete="email">
                                    </div>
                                    @error('email')
                                        <span class="invalid-feedback d-block mt-1" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label small fw-bold">{{ __('messages.password') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input id="password" type="password"
                                               class="form-control border-start-0 @error('password') is-invalid @enderror"
                                               name="password"
                                               placeholder="{{ __('messages.create_password') }}"
                                               required autocomplete="new-password">
                                    </div>
                                    @error('password')
                                        <span class="invalid-feedback d-block mt-1" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="password-confirm" class="form-label small fw-bold">{{ __('messages.confirm_password') }}</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-lock text-muted"></i>
                                        </span>
                                        <input id="password-confirm" type="password" class="form-control border-start-0"
                                               name="password_confirmation"
                                               placeholder="{{ __('messages.confirm_password_placeholder') }}"
                                               required autocomplete="new-password">
                                    </div>
                                    @error('password_confirmation')
                                        <span class="invalid-feedback d-block mt-1" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid mb-4">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-user-plus me-2"></i>{{ __('messages.create_account') }}
                                </button>
                            </div>

                            <div class="text-center">
                                <span class="text-muted">{{ __('messages.have_account') }}</span>
                                <a href="{{ route('login') }}" class="text-primary text-decoration-none ms-1">
                                    {{ __('messages.sign_in_here') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Features -->
                <div class="row g-3 mt-4 text-center text-black">
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-car-side fa-2x mb-2"></i>
                            <h6 class="mb-1">{{ __('messages.wide_selection') }}</h6>
                            <small class="text-white-50">{{ __('messages.choose_cars') }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-hand-holding-usd fa-2x mb-2"></i>
                            <h6 class="mb-1">{{ __('messages.best_prices') }}</h6>
                            <small class="text-white-50">{{ __('messages.competitive_rates') }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-headset fa-2x mb-2"></i>
                            <h6 class="mb-1">{{ __('messages.support_24_7') }}</h6>
                            <small class="text-white-50">{{ __('messages.always_help') }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .input-group-text {
        background-color: #f8f9fa;
    }
    .form-control:focus {
        box-shadow: none;
        border-color: #0061f2;
    }
    .btn-primary {
        background-color: #0061f2;
        border-color: #0061f2;
    }
    .btn-primary:hover {
        background-color: #0052cc;
        border-color: #0052cc;
    }
    .form-check-input:checked {
        background-color: #0061f2;
        border-color: #0061f2;
    }
</style>
@endpush
