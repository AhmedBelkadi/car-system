@extends('layouts.user.app')

@section('content')

    @include('layouts.user.header', ['title' => 'Car Details', 'breadcrumb' => 'Car Details'])
    <!-- Detail Start -->
    <div class="container-fluid pt-5">
        <div class="container pt-5">
            <div class="row">
                <div class="col-lg-8 mb-5">
                    <h1 class="display-4 text-uppercase mb-5">{{ $car->name }}</h1>
                    
                    <!-- Car Images Gallery -->
                    <div id="carImageCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @forelse($car->images as $index => $image)
                                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                    <img src="{{ Storage::url($image->path) }}" class="d-block w-100" alt="{{ $car->name }}">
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
                                         alt="{{ $car->name }}">
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <!-- Car Description -->
                    <div class="mb-4">
                        <h4 class="mb-3">Description</h4>
                        <p>{{ $car->description }}</p>
                    </div>

                    <!-- Car Details -->
                    <div class="row pt-2">
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-car text-primary mr-2"></i>
                            <span>Year: {{ $car->year }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-cogs text-primary mr-2"></i>
                            <span>{{ ucfirst($car->transmission) }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-road text-primary mr-2"></i>
                            <span>{{ number_format($car->mileage) }} km</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-paint-brush text-primary mr-2"></i>
                            <span>{{ ucfirst($car->color) }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-tag text-primary mr-2"></i>
                            <span>{{ $car->category->name }}</span>
                        </div>
                        <div class="col-md-3 col-6 mb-2">
                            <i class="fa fa-gas-pump text-primary mr-2"></i>
                            <span>{{ ucfirst($car->fuel_type) }}</span>
                        </div>
                    </div>

                    <!-- Reviews Section -->
                    @if($car->reviews->count() > 0)
                        <div class="mt-5">
                            <h4 class="mb-4">Customer Reviews</h4>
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
                    @if(auth()->check() && $car->rentals()->where('user_id', auth()->id())->where('status', 'completed')->exists() && !$car->reviews()->where('user_id', auth()->id())->exists())
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Share Your Experience</h5>
                                <p class="card-text">Have you rented this car? Share your experience with others!</p>
                                <a href="{{ route('user.reviews.create', ['car' => $car->id]) }}" class="btn btn-outline-primary w-100">
                                    Write a Review
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Detail End -->


    <!-- Related Car Start -->
    <div class="container-fluid pb-5">
        <div class="container pb-5">
            <h2 class="mb-4">Related Cars</h2>
            @if($relatedCars->count() > 0)
                <div class="owl-carousel related-carousel position-relative" style="padding: 0 30px;">
                    @foreach($relatedCars as $relatedCar)
                        <div class="rent-item {{ $relatedCar->status === 'available' ? 'active' : '' }}">
                            @if($relatedCar->images->count() > 0)
                                <img class="img-fluid mb-4" src="{{ Storage::url($relatedCar->images->first()->path) }}" alt="{{ $relatedCar->name }}">
                            @else
                                <img class="img-fluid mb-4" src="{{ asset('assets/img/no-image.png') }}" alt="No image available">
                            @endif
                            <h4 class="text-uppercase mb-4">{{ $relatedCar->name }}</h4>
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
                                <span class="badge {{ $relatedCar->status === 'available' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($relatedCar->status) }}
                                </span>
                            </div>
                            <a class="btn btn-primary px-3 w-100" href="{{ route('user.cars.show', $relatedCar->id) }}">View Details</a>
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

@push('styles')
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
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter handling
        const filters = ['category', 'name', 'availability'];
        const priceInputs = ['price-min', 'price-max'];

        filters.forEach(filter => {
            document.getElementById(`${filter}-filter`).addEventListener('change', applyFilters);
        });

        priceInputs.forEach(input => {
            document.getElementById(input).addEventListener('input', applyFilters);
        });

        function applyFilters() {
            let url = new URL(window.location.href);
            
            // Add select filters
            filters.forEach(filter => {
                const value = document.getElementById(`${filter}-filter`).value;
                if (value) {
                    url.searchParams.set(filter, value);
                } else {
                    url.searchParams.delete(filter);
                }
            });

            // Add price range
            const minPrice = document.getElementById('price-min').value;
            const maxPrice = document.getElementById('price-max').value;
            if (minPrice) url.searchParams.set('min_price', minPrice);
            if (maxPrice) url.searchParams.set('max_price', maxPrice);

            window.location.href = url.toString();
        }

        // Initialize Owl Carousel for related cars
        $('.related-carousel').owlCarousel({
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
    });
</script>
@endpush
