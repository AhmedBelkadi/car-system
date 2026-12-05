@extends('layouts.app')

@section('content')

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('messages.edit_car') }}: {{ $car->brand }} {{ $car->model }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Basic Information -->
                        <h6 class="text-primary mb-3">{{ __('messages.basic_information') }}</h6>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="brand" class="form-label">{{ __('messages.car_brand') }}</label>
                                <input type="text" class="form-control @error('brand') is-invalid @enderror" 
                                       id="brand" name="brand" value="{{ old('brand', $car->brand) }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="model" class="form-label">{{ __('messages.car_model') }}</label>
                                <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                       id="model" name="model" value="{{ old('model', $car->model) }}" required>
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="year" class="form-label">{{ __('messages.year') }}</label>
                                <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                       id="year" name="year" value="{{ old('year', $car->year) }}" required>
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="license_plate" class="form-label">{{ __('messages.license_plate') }}</label>
                                <input type="text" class="form-control @error('license_plate') is-invalid @enderror" 
                                       id="license_plate" name="license_plate" value="{{ old('license_plate', $car->license_plate) }}" required>
                                @error('license_plate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Specifications -->
                        <h6 class="text-primary mb-3">{{ __('messages.specifications') }}</h6>
                        <div class="row mb-4">
                            <div class="col-md-3">
                                <label for="transmission" class="form-label">{{ __('messages.transmission') }}</label>
                                <select class="custom-select @error('transmission') is-invalid @enderror" 
                                        id="transmission" name="transmission" required>
                                    <option value="manual" {{ old('transmission', $car->transmission) == 'manual' ? 'selected' : '' }}>{{ __('messages.manual') }}</option>
                                    <option value="automatic" {{ old('transmission', $car->transmission) == 'automatic' ? 'selected' : '' }}>{{ __('messages.automatic') }}</option>
                                </select>
                                @error('transmission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="fuel_type" class="form-label">{{ __('messages.fuel_type') }}</label>
                                <select class="custom-select @error('fuel_type') is-invalid @enderror" 
                                        id="fuel_type" name="fuel_type" required>
                                    <option value="petrol" {{ old('fuel_type', $car->fuel_type) == 'petrol' ? 'selected' : '' }}>{{ __('messages.petrol') }}</option>
                                    <option value="diesel" {{ old('fuel_type', $car->fuel_type) == 'diesel' ? 'selected' : '' }}>{{ __('messages.diesel') }}</option>
                                    <option value="electric" {{ old('fuel_type', $car->fuel_type) == 'electric' ? 'selected' : '' }}>{{ __('messages.electric') }}</option>
                                    <option value="hybrid" {{ old('fuel_type', $car->fuel_type) == 'hybrid' ? 'selected' : '' }}>{{ __('messages.hybrid') }}</option>
                                </select>
                                @error('fuel_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="mileage" class="form-label">{{ __('messages.mileage') }}</label>
                                <input type="number" class="form-control @error('mileage') is-invalid @enderror" 
                                       id="mileage" name="mileage" value="{{ old('mileage', $car->mileage) }}" required>
                                @error('mileage')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-3">
                                <label for="color" class="form-label">{{ __('messages.color') }}</label>
                                <input type="text" class="form-control @error('color') is-invalid @enderror" 
                                       id="color" name="color" value="{{ old('color', $car->color) }}" required>
                                @error('color')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Rental Information -->
                        <h6 class="text-primary mb-3">{{ __('messages.rental_information') }}</h6>
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label for="category_id" class="form-label">{{ __('messages.category') }}</label>
                                <select class="custom-select @error('category_id') is-invalid @enderror" 
                                        id="category_id" name="category_id" required>
                                    <option value="">{{ __('messages.select_category') }}</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                            {{ old('category_id', $car->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="daily_rate" class="form-label">{{ __('messages.daily_rate') }}</label>
                                <input type="number" step="0.01" class="form-control @error('daily_rate') is-invalid @enderror" 
                                       id="daily_rate" name="daily_rate" value="{{ old('daily_rate', $car->daily_rate) }}" required>
                                @error('daily_rate')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="status" class="form-label">{{ __('messages.status') }}</label>
                                <select class="custom-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="available" {{ old('status', $car->status) == 'available' ? 'selected' : '' }}>{{ __('messages.available') }}</option>
                                    <option value="rented" {{ old('status', $car->status) == 'rented' ? 'selected' : '' }}>{{ __('messages.rented') }}</option>
                                    <option value="maintenance" {{ old('status', $car->status) == 'maintenance' ? 'selected' : '' }}>{{ __('messages.maintenance') }}</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <h6 class="text-primary mb-3">{{ __('messages.additional_information') }}</h6>
                        <div class="mb-4">
                            <label for="description" class="form-label">{{ __('messages.description') }}</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3">{{ old('description', $car->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Images -->
                        <h6 class="text-primary mb-3">{{ __('messages.car_images') }}</h6>
                        <div class="mb-4">
                            <label class="form-label d-block">{{ __('messages.current_images') }}</label>
                            <div class="row g-3">
                                @forelse($car->images as $image)
                                    <div class="col-md-3 col-sm-6">
                                        <div class="position-relative">
                                            <img src="{{ Storage::url($image->path) }}" 
                                                 alt="Car Image" 
                                                 class="img-thumbnail w-100"
                                                 style="height: 150px; object-fit: cover;">
                                            <form action="{{ route('admin.cars.images.delete', $image) }}" 
                                                  method="POST" 
                                                  class="position-absolute" 
                                                  style="top: 5px; right: 5px;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-danger btn-sm rounded-circle" 
                                                        onclick="return confirm('{{ __('messages.delete_image_confirm') }}')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12">
                                        <p class="text-muted">{{ __('messages.no_images_available') }}</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="images" class="form-label">{{ __('messages.add_new_images') }}</label>
                            <input type="file" class="form-control @error('images') is-invalid @enderror" 
                                   id="images" name="images[]" multiple accept="image/*">
                            @error('images')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">{{ __('messages.image_formats') }}</small>
                        </div>

                        <!-- Form Actions -->
                        <div class="text-end">
                            <a href="{{ route('admin.cars.show', $car) }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
                            <button type="submit" class="btn btn-primary">{{ __('messages.update_car') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection 