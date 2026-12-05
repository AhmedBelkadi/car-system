@extends('layouts.app')

@section('content')
<div class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
    <div class="text-center">
        <!-- Error Illustration -->
        <div class="mb-4">
            <i class="fas fa-search fa-5x text-primary mb-3 opacity-75"></i>
            <h1 class="display-1 fw-bold text-primary">404</h1>
        </div>

        <!-- Error Message -->
        <div class="mb-5">
            <h2 class="h3 mb-3">Page Not Found</h2>
            <p class="text-muted mb-4">
                Oops! The page you're looking for doesn't exist or has been moved.<br>
                Don't worry, you can find your way back using the links below.
            </p>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('home.index') }}" class="btn btn-primary">
                    <i class="fas fa-home me-2"></i>Go to Homepage
                </a>
                <a href="javascript:history.back()" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Go Back
                </a>
            </div>
        </div>

        <!-- Additional Help -->
        <div class="text-muted small">
            <p class="mb-2">Here are some helpful links:</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('cars.index') }}" class="text-decoration-none">Browse Cars</a>
                <span class="text-muted">•</span>
                <a href="{{ route('contact.index') }}" class="text-decoration-none">Contact Support</a>
                <span class="text-muted">•</span>
                <a href="{{ route('blog.index') }}" class="text-decoration-none">Read Blog</a>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.min-vh-100 {
    min-height: calc(100vh - 150px) !important;
}

.fa-search {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}
</style>
@endpush
@endsection 