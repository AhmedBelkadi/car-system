@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Car Status</h1>
    </div>

    <!-- Status Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="btn-group w-100" role="group">
                <input type="radio" class="btn-check" name="status" id="all" autocomplete="off" checked>
                <label class="btn btn-outline-secondary" for="all">
                    All Cars ({{ App\Models\Car::count() }})
                </label>

                <input type="radio" class="btn-check" name="status" id="available" autocomplete="off">
                <label class="btn btn-outline-success" for="available">
                    Available ({{ App\Models\Car::where('status', 'available')->count() }})
                </label>

                <input type="radio" class="btn-check" name="status" id="rented" autocomplete="off">
                <label class="btn btn-outline-warning" for="rented">
                    Rented ({{ App\Models\Car::where('status', 'rented')->count() }})
                </label>

                <input type="radio" class="btn-check" name="status" id="maintenance" autocomplete="off">
                <label class="btn btn-outline-danger" for="maintenance">
                    Maintenance ({{ App\Models\Car::where('status', 'maintenance')->count() }})
                </label>
            </div>
        </div>
    </div>

    <div class="row" id="cars-grid">
        @foreach($cars as $car)
            <div class="col-md-4 mb-4 car-item" data-status="{{ $car->status }}">
                <div class="card h-100">
                    @if($car->images->first())
                        <img src="{{ Storage::url($car->images->first()->path) }}" 
                             class="card-img-top" 
                             alt="{{ $car->brand }} {{ $car->model }}"
                             style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $car->brand }} {{ $car->model }}</h5>
                        <p class="card-text">
                            <small class="text-muted">{{ $car->license_plate }}</small>
                        </p>
                        <div class="mb-2">
                            <span class="badge text-white bg-{{ $car->status === 'available' ? 'success' : ($car->status === 'rented' ? 'warning' : 'danger') }}">
                                {{ ucfirst($car->status) }}
                            </span>
                        </div>
                        <dl class="row mb-0">
                            <dt class="col-sm-6">Category:</dt>
                            <dd class="col-sm-6">{{ $car->category->name }}</dd>

                            <dt class="col-sm-6">Daily Rate:</dt>
                            <dd class="col-sm-6">${{ number_format($car->daily_rate, 2) }}</dd>

                            @if($car->status === 'rented')
                                <dt class="col-sm-6">Return Date:</dt>
                                <dd class="col-sm-6">
                                    {{ $car->activeRental->end_date->format('Y-m-d') }}
                                </dd>
                            @endif

                            @if($car->status === 'maintenance')
                                <dt class="col-sm-6">Expected Return:</dt>
                                <dd class="col-sm-6">
                                    {{ $car->maintenanceRecord->expected_completion_date->format('Y-m-d') }}
                                </dd>
                            @endif
                        </dl>
                    </div>
                    <div class="card-footer">
                        <div class="btn-group w-100" role="group">
                            @if($car->status === 'available')
                                <a href="{{ route('agent.rentals.create', ['car_id' => $car->id]) }}" 
                                   class="btn btn-success btn-sm">
                                    <i class="fas fa-key"></i> Start Rental
                                </a>
                            @endif
                            @if($car->status === 'rented')
                                <form action="{{ route('agent.rentals.return', $car->activeRental) }}" 
                                      method="POST" 
                                      class="d-inline w-100">
                                    @csrf
                                    @method('PUT')
                                    <button type="submit" 
                                            class="btn btn-warning btn-sm w-100"
                                            onclick="return confirm('Are you sure you want to mark this car as returned?')">
                                        <i class="fas fa-undo"></i> Mark as Returned
                                    </button>
                                </form>
                            @endif
                            <button type="button" 
                                    class="btn btn-info btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#carModal{{ $car->id }}">
                                <i class="fas fa-eye"></i> Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Car Details Modal -->
            <div class="modal fade" id="carModal{{ $car->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">{{ $car->brand }} {{ $car->model }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Brand & Model:</dt>
                                <dd class="col-sm-8">{{ $car->brand }} {{ $car->model }}</dd>

                                <dt class="col-sm-4">Year:</dt>
                                <dd class="col-sm-8">{{ $car->year }}</dd>

                                <dt class="col-sm-4">License Plate:</dt>
                                <dd class="col-sm-8">{{ $car->license_plate }}</dd>

                                <dt class="col-sm-4">Category:</dt>
                                <dd class="col-sm-8">{{ $car->category->name }}</dd>

                                <dt class="col-sm-4">Status:</dt>
                                <dd class="col-sm-8">
                                    <span class="badge text-white bg-{{ $car->status === 'available' ? 'success' : ($car->status === 'rented' ? 'warning' : 'danger') }}">
                                        {{ ucfirst($car->status) }}
                                    </span>
                                </dd>

                                <dt class="col-sm-4">Daily Rate:</dt>
                                <dd class="col-sm-8">${{ number_format($car->daily_rate, 2) }}</dd>

                                <dt class="col-sm-4">Transmission:</dt>
                                <dd class="col-sm-8">{{ ucfirst($car->transmission) }}</dd>

                                <dt class="col-sm-4">Fuel Type:</dt>
                                <dd class="col-sm-8">{{ ucfirst($car->fuel_type) }}</dd>

                                @if($car->features)
                                    <dt class="col-sm-4">Features:</dt>
                                    <dd class="col-sm-8">
                                        @foreach($car->features as $feature)
                                            <span class="badge text-white bg-secondary">{{ str_replace('_', ' ', ucfirst($feature)) }}</span>
                                        @endforeach
                                    </dd>
                                @endif
                            </dl>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $cars->links() }}
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const statusFilters = document.querySelectorAll('input[name="status"]');
    const carsGrid = document.getElementById('cars-grid');
    const carItems = document.querySelectorAll('.car-item');

    statusFilters.forEach(filter => {
        filter.addEventListener('change', function() {
            const selectedStatus = this.id;
            
            carItems.forEach(item => {
                if (selectedStatus === 'all' || item.dataset.status === selectedStatus) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush
@endsection 