@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ __('messages.cars_management') }}</h1>
        <a href="{{ route('admin.cars.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ __('messages.add_new_car') }}
        </a>
    </div>

 

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="{{ route('admin.cars.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="status" class="form-label">{{ __('messages.status') }}</label>
                    <select class="custom-select" id="status" name="status">
                        <option value="">{{ __('messages.all_statuses') }}</option>
                        <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>{{ __('messages.available') }}</option>
                        <option value="rented" {{ request('status') === 'rented' ? 'selected' : '' }}>{{ __('messages.rented') }}</option>
                        <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>{{ __('messages.maintenance') }}</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="category" class="form-label">{{ __('messages.category') }}</label>
                        <select class="custom-select" id="category" name="category">
                        <option value="">{{ __('messages.all_categories') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="search" class="form-label">{{ __('messages.search_brand_model') }}</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Enter brand or model name">
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <div class="d-grid gap-2 w-100">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> {{ __('messages.filter') }}
                        </button>
                        @if(request()->hasAny(['status', 'category', 'search']))
                            <a href="{{ route('admin.cars.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> {{ __('messages.clear') }}
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th class="text-center">{{ __('messages.id') }}</th>
                            <th class="text-center">{{ __('messages.image') }}</th>
                            <th class="text-center">{{ __('messages.brand_model') }}</th>
                            <th class="text-center">{{ __('messages.category') }}</th>
                            <th class="text-center">{{ __('messages.license_plate') }}</th>
                            <th class="text-center">{{ __('messages.car_color') }}</th>
                            <th class="text-center">{{ __('messages.status') }}</th>
                            <!-- <th>Daily Rate</th> -->
                            <th class="text-center">{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cars as $car)
                            <tr>
                                <td class="text-center">{{ $car->id }}</td>
                                <td class="text-center">
                                    @if($car->images->first())
                                        <img src="{{ Storage::url($car->images->first()->path) }}" 
                                             alt="{{ $car->brand }} {{ $car->model }}"
                                             class="img-thumbnail"
                                             style="max-width: 50px;">
                                    @else
                                        <span class="text-muted">{{ __('messages.no_image') }}</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $car->brand }} {{ $car->model }}</td>
                                <td class="text-center">{{ $car->category->name }}</td>
                                <td class="text-center">{{ $car->license_plate }}</td>
                                <td class="text-center">{{ $car->color }}</td>
                                <td class="text-center">
                                    <span class="badge text-white bg-{{ $car->status === 'available' ? 'success' : ($car->status === 'rented' ? 'warning' : 'danger') }}">
                                        {{ __('messages.' . $car->status) }}
                                    </span>
                                </td>
                                <!-- <td>${{ number_format($car->daily_rate, 2) }}</td> -->
                                <td class="text-right">
                                    <a href="{{ route('admin.cars.show', $car->slug) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.cars.images.index', $car->slug) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-images"></i>
                                    </a>
                                    <a href="{{ route('admin.cars.edit', $car->slug) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.cars.destroy', $car->slug) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this car?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td  colspan="8" class="text-center">{{ __('messages.no_cars_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $cars->links() }}
            </div>
        </div>
    </div>
<!-- </div> -->
@endsection 