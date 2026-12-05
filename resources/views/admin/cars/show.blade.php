@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <h1>{{ $car->brand }} {{ $car->model }}</h1>
            <div>
                <a href="{{ route('admin.cars.edit', $car) }}" class="btn btn-primary">
                    <i class="fas fa-edit"></i> {{ __('messages.edit_car') }}
                </a>
                <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> {{ __('messages.back_to_list') }}
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Car Images -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('messages.car_images') }}</h5>
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#uploadImagesModal">
                        <i class="fas fa-upload"></i> {{ __('messages.upload_images') }}
                    </button>
                </div>
                <div class="card-body">
                    <div id="carImageCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            @php
                                $hasValidImages = false;
                            @endphp
                            @forelse($car->images as $index => $image)
                                @php
                                    $imagePath = $image->path;
                                    $imageExists = Storage::disk('public')->exists($imagePath);
                                    if ($imageExists) {
                                        $hasValidImages = true;
                                    }
                                @endphp
                                @if($imageExists)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <img src="{{ Storage::disk('public')->url($imagePath) }}" 
                                             class="d-block w-100" 
                                             style="height: 400px; object-fit: cover;"
                                             alt="{{ $car->brand }} {{ $car->model }}">
                                    </div>
                                @endif
                            @empty
                                <div class="carousel-item active">
                                    <div class="text-center p-4 bg-light" style="height: 400px;">
                                        <i class="fas fa-image fa-3x text-muted mt-5"></i>
                                        <p class="mt-3">{{ __('messages.no_images_available') }}</p>
                                    </div>
                                </div>
                            @endforelse

                            @if(!$hasValidImages && $car->images->count() > 0)
                                <div class="carousel-item active">
                                    <div class="text-center p-4 bg-light" style="height: 400px;">
                                        <i class="fas fa-exclamation-triangle fa-3x text-warning mt-5"></i>
                                        <p class="mt-3">{{ __('messages.images_not_found') }}</p>
                                    </div>
                                </div>
                            @endif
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

                    @if($car->images->count() > 0)
                        <div class="row mt-3">
                            @foreach($car->images as $image)
                                @php
                                    $imagePath = $image->path;
                                    $imageExists = Storage::disk('public')->exists($imagePath);
                                @endphp
                                @if($imageExists)
                                    <div class="col-3 mb-2">
                                        <img src="{{ Storage::disk('public')->url($imagePath) }}" 
                                             class="img-thumbnail" 
                                             style="cursor: pointer; height: 100px; object-fit: cover;"
                                             onclick="$('#carImageCarousel').carousel({{ $loop->index }})"
                                             alt="Thumbnail">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Car Details -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Car Details</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.cars.edit', $car->slug) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Edit Car
                        </a>
                        <a href="{{ route('admin.cars.images.index', $car->slug) }}" class="btn btn-primary">
                            <i class="fas fa-images"></i> Manage Images
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="alert alert-{{ $car->status === 'available' ? 'success' : ($car->status === 'rented' ? 'warning' : 'danger') }}">
                                <strong>{{ __('messages.current_status') }}:</strong> 
                                {{ __('messages.' . $car->status) }}
                                @if($car->status === 'rented')
                                    @if($car->activeRental)
                                        - {{ __('messages.rented_until') }} {{ $car->activeRental->end_date->format('M d, Y') }}
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>

                    <table class="table">
                        <tr>
                            <th width="35%">{{ __('messages.category') }}:</th>
                            <td>{{ $car->category->name }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('messages.car_year') }}:</th>
                            <td>{{ $car->year }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('messages.car_license_plate') }}:</th>
                            <td>{{ $car->license_plate }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('messages.car_daily_rate') }}:</th>
                            <td>${{ number_format($car->daily_rate, 2) }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('messages.car_mileage') }}:</th>
                            <td>{{ number_format($car->mileage) }} km</td>
                        </tr>
                        <tr>
                            <th>{{ __('messages.car_color') }}:</th>
                            <td>{{ ucfirst($car->color) }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('messages.car_transmission') }}:</th>
                            <td>{{ __('messages.' . $car->transmission) }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('messages.car_fuel_type') }}:</th>
                            <td>{{ __('messages.' . $car->fuel_type) }}</td>
                        </tr>
                    </table>

                    @if($car->description)
                        <h6 class="mt-4">{{ __('messages.car_description') }}:</h6>
                        <p class="text-muted">{{ $car->description }}</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Current Rental/Reservation Status -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('messages.rental_status') }}</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>{{ __('messages.active_rental') }}</h6>
                            @if($car->activeRental)
                                <table class="table table-sm">
                                    <tr>
                                        <th>{{ __('messages.customer') }}:</th>
                                        <td>{{ $car->activeRental->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('messages.start_date') }}:</th>
                                        <td>{{ $car->activeRental->start_date->format('M d, Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('messages.end_date') }}:</th>
                                        <td>{{ $car->activeRental->end_date->format('M d, Y') }}</td>
                                    </tr>
                                </table>
                            @else
                                <p class="text-muted">{{ __('messages.no_active_rental') }}</p>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h6>{{ __('messages.upcoming_reservations') }}</h6>
                            @if($car->upcomingReservations && $car->upcomingReservations->count() > 0)
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>{{ __('messages.customer') }}</th>
                                            <th>{{ __('messages.start_date') }}</th>
                                            <th>{{ __('messages.end_date') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($car->upcomingReservations as $reservation)
                                            <tr>
                                                <td>{{ $reservation->user->name }}</td>
                                                <td>{{ $reservation->start_date->format('M d, Y') }}</td>
                                                <td>{{ $reservation->end_date->format('M d, Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p class="text-muted">{{ __('messages.no_upcoming_reservations') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">{{ __('messages.customer_reviews') }}</h5>
                </div>
                <div class="card-body">
                    @if($car->reviews && $car->reviews->count() > 0)
                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <h2 class="mb-0">{{ number_format($car->reviews->avg('rating'), 1) }}/5.0</h2>
                                <div class="text-warning mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star{{ $i <= round($car->reviews->avg('rating')) ? '' : '-o' }}"></i>
                                    @endfor
                                </div>
                                <p class="text-muted">{{ $car->reviews->count() }} reviews</p>
                            </div>
                            <div class="col-md-9">
                                <div class="rating-bars">
                                    @for($i = 5; $i >= 1; $i--)
                                        @php
                                            $count = $car->reviews->where('rating', $i)->count();
                                            $percentage = $car->reviews->count() > 0 ? ($count / $car->reviews->count() * 100) : 0;
                                        @endphp
                                        <div class="row align-items-center mb-1">
                                            <div class="col-2">{{ $i }} stars</div>
                                            <div class="col-8">
                                                <div class="progress" style="height: 10px;">
                                                    <div class="progress-bar bg-warning" role="progressbar" 
                                                         style="width: {{ $percentage }}%" 
                                                         aria-valuenow="{{ $percentage }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100"></div>
                                                </div>
                                            </div>
                                            <div class="col-2">{{ $count }}</div>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>

                        <div class="reviews-list">
                            @foreach($car->reviews->sortByDesc('created_at') as $review)
                                <div class="review-item border-bottom pb-3 mb-3">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h6 class="mb-1">{{ $review->user->name }}</h6>
                                            <div class="text-warning">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star{{ $i <= $review->rating ? '' : '-o' }}"></i>
                                                @endfor
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $review->created_at->format('M d, Y') }}</small>
                                    </div>
                                    <p class="mt-2 mb-0">{{ $review->comment }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted text-center">No reviews yet</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Maintenance History -->
        <div class="col-md-12 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">{{ __('messages.maintenance_history') }}</h5>
                    <a href="{{ route('admin.maintenances.create', ['car_id' => $car->id]) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus"></i> {{ __('messages.add_maintenance_record') }}
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.maintenance_start_date') }}</th>
                                    <th>{{ __('messages.maintenance_end_date') }}</th>
                                    <th>{{ __('messages.maintenance_type') }}</th>
                                    <th>{{ __('messages.maintenance_details') }}</th>
                                    <th>{{ __('messages.maintenance_cost') }}</th>
                                    <th>{{ __('messages.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($car->maintenances->sortByDesc('date_performed') as $record)
                                    <tr>
                                        <td>{{ $record->start_date->format('M d, Y') }}</td>
                                        <td>{{ $record->end_date->format('M d, Y') }}</td>
                                        <td>{{ ucfirst($record->type) }}</td>
                                        <td>{{ $record->description }}</td>
                                        <td>${{ number_format($record->cost, 2) }}</td>
                                        <td>
                                            <a href="{{ route('admin.maintenances.edit', $record) }}" 
                                               class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">{{ __('messages.no_maintenance_records') }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Upload Images Modal -->
<div class="modal fade" id="uploadImagesModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ __('messages.upload_images') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.cars.images.store', $car->slug) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="images" class="form-label">{{ __('messages.select_images') }}</label>
                        <input type="file" class="form-control" id="images" name="images[]" multiple accept="image/*" required>
                        <small class="text-muted">{{ __('messages.image_formats') }}</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                    <button type="submit" class="btn btn-primary">{{ __('messages.upload') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection 