@extends('layouts.user.app')

@section('content')
@include('layouts.user.header', ['title' => __('messages.make_a_reservation'), 'breadcrumb' => __('messages.reservations')])
    <!-- <div class="row"> -->
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('messages.make_a_reservation') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.reservations.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="car_id" value="{{ $car->id }}">

                        <!-- Car Details -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        @if($car->images->first())
                                            <img src="{{ Storage::url($car->images->first()->path) }}"
                                                 class="img-fluid rounded"
                                                 alt="{{ $car->brand }} {{ $car->model }}">
                                        @endif
                                    </div>
                                    <div class="col-md-8">
                                        <h5>{{ $car->brand }} {{ $car->model }}</h5>
                                        <p class="text-muted">{{ $car->category->name }} • {{ $car->year }}</p>
                                        <dl class="row mb-0">
                                            <dt class="col-sm-4">{{ __('messages.daily_rate') }}:</dt>
                                                <dd class="col-sm-8">${{ number_format($car->daily_rate, 2) }}</dd>

                                                <dt class="col-sm-4">{{ __('messages.transmission') }}:</dt>
                                            <dd class="col-sm-8">{{ ucfirst($car->transmission) }}</dd>

                                            <dt class="col-sm-4">{{ __('messages.fuel_type') }}:</dt>
                                            <dd class="col-sm-8">{{ ucfirst($car->fuel_type) }}</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reservation Details -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">{{ __('messages.start_date') }}</label>
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                           id="start_date" name="start_date" 
                                           value="{{ old('start_date') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">{{ __('messages.end_date') }}</label>
                                    <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                           id="end_date" name="end_date" 
                                           value="{{ old('end_date') }}" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Pickup and Dropoff Locations -->
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pickup_location" class="form-label">{{ __('messages.pickup_location') }}</label>
                                    <input type="text" class="form-control @error('pickup_location') is-invalid @enderror" 
                                           id="pickup_location" name="pickup_location" 
                                           value="{{ old('pickup_location') }}" 
                                           placeholder="{{ __('messages.enter_pickup_location') }}" required>
                                    @error('pickup_location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dropoff_location" class="form-label">{{ __('messages.dropoff_location') }}</label>
                                    <input type="text" class="form-control @error('dropoff_location') is-invalid @enderror" 
                                           id="dropoff_location" name="dropoff_location" 
                                           value="{{ old('dropoff_location') }}" 
                                           placeholder="{{ __('messages.enter_dropoff_location') }}" required>
                                    @error('dropoff_location')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Additional Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label">{{ __('messages.additional_notes') }}</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3" 
                                      placeholder="{{ __('messages.any_special_requests_or_notes_for_your_reservation') }}">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Price Summary -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title">{{ __('messages.price_summary') }}</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">{{ __('messages.duration') }}: <span id="duration">0</span> {{ __('messages.days') }}</p>
                                        <p class="mb-1">{{ __('messages.daily_rate') }}: ${{ number_format($car->daily_rate, 2) }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1">{{ __('messages.total') }}: $<span id="total">0.00</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <a href="{{ route('cars.show', $car) }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-calendar-check me-2"></i>
                                {{ __('messages.make_reservation') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <!-- </div> -->



@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const dailyRate = {{ $car->daily_rate }};

    function calculateTotal() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);

        if (startDate && endDate && endDate > startDate) {
            const duration = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
            const total = duration * dailyRate;
           

            document.getElementById('duration').textContent = duration;
            document.getElementById('total').textContent = total.toFixed(2);
        } else {
            document.getElementById('duration').textContent = '0';
            document.getElementById('total').textContent = '0.00';
        }
    }

    startDateInput.addEventListener('change', calculateTotal);
    endDateInput.addEventListener('change', calculateTotal);

    // Set minimum end date when start date is selected
    startDateInput.addEventListener('change', function() {
        endDateInput.min = this.value;
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
    });

    // Set minimum date to today for start date
    const today = new Date().toISOString().split('T')[0];
    startDateInput.min = today;

    // Update end date minimum when start date changes
    startDateInput.addEventListener('change', function() {
        endDateInput.min = this.value;
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
    });
});
</script>
@endsection
    