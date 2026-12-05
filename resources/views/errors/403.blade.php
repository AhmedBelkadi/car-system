@extends('layouts.app')

@section('content')
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="text-center">
        <!-- Error Illustration -->
        <div class="mb-4">
            <i class="fas fa-lock fa-5x text-danger mb-3 opacity-75"></i>
            <h1 class="display-1 fw-bold text-danger">403</h1>
        </div>

        <!-- Error Message -->
        <div class="mb-5">
            <h2 class="h3 mb-3">Access Denied</h2>
            <p class="text-muted mb-4">
                Sorry, you don't have permission to access this page.<br>
                @guest
                    Please log in to access this content or contact support for assistance.
                @else
                    If you believe this is a mistake, please contact support for assistance.
                @endguest
            </p>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-center gap-3">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Log In
                    </a>
                @endguest
                <a href="{{ route('home.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-home me-2"></i>Go to Homepage
                </a>
                <a href="javascript:history.back()" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Go Back
                </a>
            </div>
        </div>

        <!-- Additional Help -->
        <div class="text-muted small">
            <p class="mb-2">Need help? Try these options:</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('contact.index') }}" class="text-decoration-none">Contact Support</a>
                <span class="text-muted">•</span>
                @guest
                    <span class="text-muted">•</span>
                    <a href="{{ route('register') }}" class="text-decoration-none">Create Account</a>
                @endguest
            </div>
        </div>
    </div>
</div>

@endsection 
@section('styles')
<style>
.min-vh-100 {
    min-height: calc(100vh - 150px) !important;
}

.fa-lock {
    animation: shake 0.5s ease-in-out infinite;
    animation-iteration-count: 1;
}

@keyframes shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-5px) rotate(-5deg); }
    75% { transform: translateX(5px) rotate(5deg); }
}

.btn:hover .fa-lock {
    animation: shake 0.5s ease-in-out infinite;
}
</style>
@endsection