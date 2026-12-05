@extends('layouts.app-auth')

@section('content')
<div class="min-vh-100 d-flex align-items-center py-5" >
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="card shadow-lg border-0 rounded-lg">
                    <div class="card-header bg-white text-center p-4 border-0">
                        <h2 class="font-weight-bold mb-2">{{ __('messages.welcome_back') }}</h2>
                        <p class="text-muted mb-0">{{ __('messages.welcomeLogin') }}</p>
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-bold">{{ __('messages.email') }}</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input id="email" type="email"
                                           class="form-control border-start-0 @error('email') is-invalid @enderror"
                                           name="email" value="{{ old('email') }}"
                                           placeholder="{{ __('messages.enter_email') }}"
                                           required autocomplete="email" autofocus>
                                </div>
                                @error('email')
                                    <span class="invalid-feedback d-block mt-1" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label for="password" class="form-label small fw-bold">{{ __('messages.password') }}</label>
                                </div>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input id="password" type="password"
                                           class="form-control border-start-0 @error('password') is-invalid @enderror"
                                           name="password"
                                           placeholder="{{ __('messages.enter_password') }}"
                                           required autocomplete="current-password">
                                </div>
                                @error('password')
                                    <span class="invalid-feedback d-block mt-1" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                           {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label small" for="remember">
                                        {{ __('messages.keep_signed_in') }}
                                    </label>
                                </div>
                            </div>

                            <div class="d-grid mb-4 ">
                                <button type="submit" class="btn btn-primary btn-lg w-100 ">
                                    <i class="fas fa-sign-in-alt me-2"></i>{{ __('messages.sign_in') }}
                                </button>
                            </div>

                            <div class="text-center">
                                <span class="text-muted">{{ __('messages.no_account') }}</span>
                                <a href="{{ route('register') }}" class="text-primary text-decoration-none ms-1">
                                    {{ __('messages.create_one_now') }}
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Additional Features -->
                <div class="row g-3 mt-4 text-center text-black">
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-shield-alt fa-2x mb-2"></i>
                            <h6 class="mb-1">{{ __('messages.secure_system') }}</h6>
                            <small class="text-white-50">{{ __('messages.protected_safe') }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <h6 class="mb-1">{{ __('messages.support_24_7') }}</h6>
                            <small class="text-white-50">{{ __('messages.always_available') }}</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3">
                            <i class="fas fa-car fa-2x mb-2"></i>
                            <h6 class="mb-1">{{ __('messages.easy_booking') }}</h6>
                            <small class="text-white-50">{{ __('messages.quick_simple') }}</small>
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
</style>
@endpush
