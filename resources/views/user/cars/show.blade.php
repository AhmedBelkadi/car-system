@extends('layouts.user.app')

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header">
        <h1 class="display-3 text-uppercase text-white mb-3">{{ __('messages.car_detail') }}</h1>
        <div class="d-inline-flex text-white">
            <h6 class="text-uppercase m-0"><a class="text-white" href="{{ route('home.index') }}">{{ __('messages.home') }}</a></h6>
            <h6 class="text-body m-0 px-3">/</h6>
            <h6 class="text-uppercase text-body m-0">{{ $car->brand }} {{ $car->model }}</h6>
        </div>
    </div>
    <!-- Page Header End -->

    <!-- Detail Start -->
    <div class="container-fluid pt-5">
        <div class="container pt-5">
            <div class="row">
                <div class="col-lg-8 mb-5">
                    <h1 class="display-4 text-uppercase mb-5">{{ $car->brand }} {{ $car->model }}</h1>
                    
                    <!-- Car Images Gallery -->
                    <div id="carImageCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @forelse($car->images as $index => $image)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ Storage::url($image->path) }}" class="d-block w-100" alt="{{ $car->brand }} {{ $car->model }}">
                                </div>
                            @empty
                                <div class="carousel-item active">
                                    <img src="{{ asset('assets/img/no-image.png') }}" class="d-block w-100" alt="No image available">
                                </div>
                            @endforelse
                        </div>
                        @if($car->images->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#carImageCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#carImageCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        @endif
                    </div>

                    <!-- Thumbnails -->
                    @if($car->images->count() > 1)
                        <div class="row mx-n2 mb-4">
                            @foreach($car->images as $index => $image)
                                <div class="col-md-3 col-6 px-2 pb-2">
                                    <img src="{{ Storage::url($image->path) }}" 
                                         class="img-fluid w-100 cursor-pointer" 
                                         onclick="$('#carImageCarousel').carousel({{ $index }})"
                                         alt="{{ $car->brand }} {{ $car->model }}">
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Car Description -->
                    <div class="mb-4">
                        <h4 class="mb-3">{{ __('messages.description') }}</h4>
                        <p>{{ $car->description }}</p>
                    </div>

                    <!-- Car Details -->
                    <div class="row pt-2">
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-car text-primary mr-2"></i>
                            <span>{{ __('messages.model') }}: {{ $car->year }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-cogs text-primary mr-2"></i>
                            <span>{{ __('messages.transmission') }}: {{ ucfirst($car->transmission) }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-road text-primary mr-2"></i>
                            <span>{{ __('messages.mileage') }}: {{ number_format($car->mileage) }}km</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-eye text-primary mr-2"></i>
                            <span>{{ __('messages.status') }}: {{ ucfirst($car->status) }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-car text-primary mr-2"></i>
                            <span>{{ __('messages.fuel_type') }}: {{ ucfirst($car->fuel_type) }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-users text-primary mr-2"></i>
                            <span>{{ __('messages.seats') }}: {{ $car->seats }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-tag text-primary mr-2"></i>
                            <span>{{ __('messages.daily_rate') }}: ${{ number_format($car->daily_rate, 2) }}</span>
                        </div>
                    </div>

                    <!-- Reviews Section -->
                    @if($car->reviews->count() > 0)
                        <div class="mt-5">
                            <h4 class="mb-4">{{ __('messages.customer_reviews') }}</h4>
                            @foreach($car->reviews as $review)
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-2">
                                            <h6 class="card-subtitle text-muted">{{ $review->user->name }}</h6>
                                            <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                                        </div>
                                        <div class="mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="fa fa-star{{ $i <= $review->rating ? ' text-warning' : '-o text-muted' }}"></i>
                                            @endfor
                                        </div>
                                        <p class="card-text">{{ $review->comment }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="col-lg-4 mb-5">
                    <!-- Availability Card -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h3 class="text-primary mb-4">${{ number_format($car->daily_rate, 2) }}/Day</h3>
                            <div class="mb-4">
                                <div class="alert alert-{{ $car->status === 'available' ? 'success' : 'danger' }}">
                                    Status: {{ ucfirst($car->status) }}
                                </div>
                            </div>
                            @if($car->status === 'available')
                                <a href="{{ route('user.reservations.create', $car->id) }}" class="btn btn-primary btn-block w-100">
                                    Reserve Now
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Add Review Button (if eligible) -->
                    @if(auth()->check() && $car->rentals()->where('user_id', auth()->id())->where('status', 'completed')->exists())
                        @php
                            $completedRental = $car->rentals()
                                ->where('user_id', auth()->id())
                                ->where('status', 'completed')
                                ->whereDoesntHave('review')
                                ->latest()
                                ->first();
                        @endphp
                        @if($completedRental)
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">{{ __('messages.share_your_experience') }}</h5>
                                    <p class="card-text">{{ __('messages.have_you_rented_this_car') }}</p>
                                    <a href="{{ route('user.reviews.create', ['rental' => $completedRental->id]) }}" class="btn btn-outline-primary w-100">
                                        {{ __('messages.write_a_review') }}
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Detail End -->


    <!-- Related Car Start -->
    <div class="container-fluid pb-5">
        <div class="container pb-5">
            <h2 class="mb-4">{{ __('messages.related_cars') }}</h2>
            @if($relatedCars->count() > 0)
                <div class="owl-carousel related-carousel position-relative" style="padding: 0 30px;">
                    @foreach($relatedCars as $relatedCar)
                        <div class="rent-item {{ $relatedCar->status === 'available' ? 'active' : '' }}">
                            @if($relatedCar->images->count() > 0)
                                <img class="img-fluid mb-4" src="{{ Storage::url($relatedCar->images->first()->path) }}" alt="{{ $relatedCar->brand }} {{ $relatedCar->model }}">
                            @else
                                <img class="img-fluid mb-4" src="{{ asset('assets/img/no-image.png') }}" alt="No image available">
                            @endif
                            <h4 class="text-uppercase mb-4">{{ $relatedCar->brand }} {{ $relatedCar->model }}</h4>
                            <div class="d-flex justify-content-center mb-4">
                                <div class="px-2">
                                    <i class="fa fa-car text-primary mr-1"></i>
                                    <span>{{ $relatedCar->year }}</span>
                                </div>
                                <div class="px-2 border-left border-right">
                                    <i class="fa fa-cogs text-primary mr-1"></i>
                                    <span>{{ strtoupper($relatedCar->transmission) }}</span>
                                </div>
                                <div class="px-2">
                                    <i class="fa fa-road text-primary mr-1"></i>
                                    <span>{{ number_format($relatedCar->mileage) }}km</span>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center px-3 mb-3">
                                <span class="text-primary">${{ number_format($relatedCar->daily_rate, 2) }}/Day</span>
                                <span class="badge text-white {{ $relatedCar->status === 'available' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($relatedCar->status) }}
                                </span>
                            </div>
                            <a class="btn btn-primary px-3 w-100" href="{{ route('cars.show', $relatedCar->slug) }}">{{ __('messages.view_details') }}</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info">
                    No related cars found.
                </div>
            @endif
        </div>
    </div>
    <!-- Related Car End -->

@endsection

@section('styles')
<style>
    .cursor-pointer {
        cursor: pointer;
    }
    .rent-item {
        padding: 15px;
        border-radius: 5px;
        transition: all 0.3s;
    }
    .rent-item:hover {
        box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }
    .rent-item .badge {
        font-size: 0.8rem;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Owl Carousel for related cars
        const carousel = $('.related-carousel');
        if (carousel.length) {
            carousel.owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: false,
                navText: [
                    '<i class="fa fa-chevron-left"></i>',
                    '<i class="fa fa-chevron-right"></i>'
                ],
                responsive: {
                    0: {
                        items: 1
                    },
                    576: {
                        items: 2
                    },
                    768: {
                        items: 3
                    }
                }
            });
        }
    });
</script>
@endsection
