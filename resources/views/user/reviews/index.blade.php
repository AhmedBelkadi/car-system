@extends('layouts.user.app')

@section('content')
@include('layouts.user.header', ['title' => 'My Reviews', 'breadcrumb' => 'Reviews'])

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">My Reviews</h5>
                </div>
                <div class="card-body p-0">
                    @if($reviews->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($reviews as $review)
                                <div class="list-group-item p-4">
                                    <div class="row">
                                        <div class="col-md-3 mb-3 mb-md-0">
                                            @if($review->car->images->first())
                                                <img src="{{ Storage::url($review->car->images->first()->path) }}" 
                                                     class="img-fluid rounded" 
                                                     alt="{{ $review->car->name }}">
                                            @else
                                                <img src="{{ asset('assets/img/no-image.png') }}" 
                                                     class="img-fluid rounded" 
                                                     alt="No image available">
                                            @endif
                                        </div>
                                        <div class="col-md-9">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h5 class="mb-0">{{ $review->car->name }}</h5>
                                                <small class="text-muted">
                                                    {{ $review->created_at->format('M d, Y') }}
                                                </small>
                                            </div>
                                            <div class="mb-3">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fa fa-star{{ $i <= $review->rating ? ' text-warning' : '-o text-muted' }}"></i>
                                                @endfor
                                            </div>
                                            <p class="mb-0">{{ $review->comment }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fa fa-comment-o fa-3x text-muted"></i>
                            </div>
                            <h5 class="text-muted">No Reviews Yet</h5>
                            <p class="text-muted mb-0">
                                You haven't submitted any reviews yet. Reviews will appear here after you complete a rental and review the car.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            @if($reviews->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $reviews->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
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
    .fa-star {
        font-size: 1.1rem;
    }
    .fa-star-o {
        font-size: 1.1rem;
    }
</style>
@endpush 