


<div class="container-fluid py-5">
    <div class="container pt-5 pb-3">
        <h1 class="display-1 text-primary text-center">{{ $subtitle }}</h1>
        <h1 class="display-4 text-uppercase text-center mb-5">{{ $title }}</h1>

        <!-- Filters Section -->
        <div class="row mb-5">
            <div class="col-lg-3 col-md-6 mb-3">
                <label class="form-label">Category</label>
                <select class="custom-select" id="category-filter">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category['id'] }}" {{ request('category') == $category['id'] ? 'selected' : '' }}>
                            {{ $category['name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <label class="form-label">Price Range</label>
                <div class="d-flex align-items-center">
                    <input type="number" class="form-control" id="price-min" placeholder="Min" value="{{ request('min_price') }}">
                    <span class="mx-2">-</span>
                    <input type="number" class="form-control" id="price-max" placeholder="Max" value="{{ request('max_price') }}">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <label class="form-label">Name</label>
                <select class="custom-select" id="name-filter">
                    <option value="">All Cars</option>
                    @foreach($brands as $name)
                        <option value="{{ $name }}" {{ request('name') == $name ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-6 mb-3">
                <label class="form-label">Availability</label>
                <select class="custom-select" id="availability-filter">
                    <option value="">All</option>
                    <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>Available Now</option>
                    <option value="unavailable" {{ request('availability') == 'unavailable' ? 'selected' : '' }}>Not Available</option>
                </select>
            </div>
        </div>

        <!-- Cars Grid -->
        <div class="row">
            @forelse ($cars as $car)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="rent-item {{ $car['status'] == 'available' ? 'active' : '' }} mb-4">
                        <div class="position-relative">
                            @if(!empty($car['images']))
                                <img class="img-fluid mb-4" src="{{ Storage::url($car['images'][0]['path']) }}" alt="{{ $car['name'] }}">
                            @else
                                <img class="img-fluid mb-4" src="{{ asset('assets/img/no-image.png') }}" alt="No image available">
                            @endif
                            <div class="position-absolute top-0 end-0 p-2">
                                <span class="badge {{ $car['status'] == 'available' ? 'bg-success' : 'bg-danger' }}">
                                    {{ ucfirst($car['status']) }}
                                </span>
                            </div>
                        </div>
                        <h4 class="text-uppercase mb-4">{{ $car['name'] }}</h4>
                        <div class="d-flex justify-content-between align-items-center px-3 mb-3">
                            <span class="text-primary h5 mb-0">${{ number_format($car['daily_rate'], 2) }}/Day</span>
                            <span class="text-muted">{{ $car['category']['name'] }}</span>
                        </div>
                        <div class="d-flex justify-content-center mb-4">
                            <div class="px-2">
                                <i class="fa fa-car text-primary mr-1"></i>
                                <span>{{ $car['name'] }}</span>
                            </div>
                            <div class="px-2 border-left border-right">
                                <i class="fa fa-cogs text-primary mr-1"></i>
                                <span>{{ strtoupper($car['transmission']) }}</span>
                            </div>
                            <div class="px-2">
                                <i class="fa fa-calendar text-primary mr-1"></i>
                                <span>{{ $car['year'] }}</span>
                            </div>
                        </div>
                        <a href="{{ route('user.cars.show', $car['id']) }}" class="btn btn-primary px-3 w-100">View Details</a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h3>No cars available matching your criteria</h3>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($cars instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="d-flex justify-content-center mt-4">
                {{ $cars->links() }}
            </div>
        @endif
    </div>
</div>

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
    });
</script>
@endpush

