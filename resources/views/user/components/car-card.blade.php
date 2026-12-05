@props(['car'])

<div class="col-lg-4 col-md-6 mb-4">
    <div class="rent-item {{ $car['status'] == 'available' ? 'active' : '' }} mb-4">
        <div class="position-relative">
            @if(!empty($car['images']))
                <div class="image-container position-relative">
                    <!-- Placeholder image that shows while loading -->
                    <img class="img-fluid mb-4 placeholder-image" 
                         src="{{ asset('assets/img/placeholder.svg') }}" 
                         alt="Loading..."
                         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                    
                    <!-- Actual image with lazy loading -->
                    <img class="img-fluid mb-4 main-image" 
                         src="{{ Storage::url($car['images'][0]['path']) }}" 
                         alt="{{ $car['brand'] }} {{ $car['model'] }}"
                         loading="lazy"
                         onload="this.previousElementSibling.style.display='none'"
                         onerror="this.previousElementSibling.style.display='block'">
                </div>
            @else
                <img class="img-fluid mb-4" 
                     src="{{ asset('assets/img/no-image.png') }}" 
                     alt="{{ __('messages.no_image') }}"
                     loading="lazy">
            @endif
            <div class="p-2">
                <span class="badge text-white {{ $car['status'] == 'available' ? 'bg-success' : 'bg-danger' }}">
                    {{ __('messages.' . $car['status']) }}
                </span>
            </div>
        </div>
        <h4 class="text-uppercase mb-4">{{ $car['brand'] }} {{ $car['model'] }}</h4>
        <div class="d-flex justify-content-between align-items-center px-3 mb-3">
            <span class="text-primary h5 mb-0">${{ number_format($car['daily_rate'], 2) }}/{{ __('messages.day') }}</span>
            <span class="text-muted">{{ $car['category']['name'] }}</span>
        </div>
        <div class="d-flex justify-content-center mb-4">
            <div class="px-2">
                <i class="fa fa-car text-primary mr-1"></i>
                <span>{{ $car['brand'] }} {{ $car['model'] }}</span>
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
        <a href="{{ route('cars.show', $car['slug']) }}" class="btn btn-primary px-3 w-100">{{ __('messages.view') }}</a>
    </div>
</div>

<style>
.image-container {
    position: relative;
    width: 100%;
    padding-top: 75%; /* 4:3 Aspect Ratio */
    overflow: hidden;
}

.image-container img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.placeholder-image {
    background-color: #f0f0f0;
    animation: pulse 1.5s infinite;
}

@keyframes pulse {
    0% { opacity: 0.6; }
    50% { opacity: 0.8; }
    100% { opacity: 0.6; }
}
</style> 