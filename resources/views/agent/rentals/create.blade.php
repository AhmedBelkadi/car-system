@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Start New Rental</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('agent.rentals.store') }}" method="POST">
                        @csrf

                        @if($reservation)
                            <input type="hidden" name="reservation_id" value="{{ $reservation->id }}">
                        @endif

                        <div class="mb-3">
                            <label for="user_id" class="form-label">Customer</label>
                            <select class="custom-select @error('user_id') is-invalid @enderror" 
                                    id="user_id" name="user_id" required
                                    {{ $reservation ? 'disabled' : '' }}>
                                <option value="">Select Customer</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ (old('user_id', $reservation?->user_id) == $user->id) ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @if($reservation)
                                <input type="hidden" name="user_id" value="{{ $reservation->user_id }}">
                            @endif
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="car_id" class="form-label">Car</label>
                            <select class="custom-select @error('car_id') is-invalid @enderror" 
                                    id="car_id" name="car_id" required
                                    {{ $reservation ? 'disabled' : '' }}>
                                <option value="">Select Car</option>
                                @foreach($cars as $car)
                                    <option value="{{ $car->id }}" 
                                            {{ (old('car_id', $selectedCar?->id) == $car->id) ? 'selected' : '' }}
                                            data-daily-rate="{{ $car->daily_rate }}">
                                        {{ $car->brand }} {{ $car->model }} - {{ $car->license_plate }} 
                                        (${{ number_format($car->daily_rate, 2) }}/day)
                                    </option>
                                @endforeach
                            </select>
                            @if($reservation)
                                <input type="hidden" name="car_id" value="{{ $reservation->car_id }}">
                            @endif
                            @error('car_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                       id="start_date" name="start_date" 
                                       value="{{ old('start_date', $reservation?->start_date?->format('Y-m-d')) }}" 
                                       required
                                       {{ $reservation ? 'disabled' : '' }}>
                                @if($reservation)
                                    <input type="hidden" name="start_date" value="{{ $reservation->start_date->format('Y-m-d') }}">
                                @endif
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                       id="end_date" name="end_date" 
                                       value="{{ old('end_date', $reservation?->end_date?->format('Y-m-d')) }}" 
                                       required
                                       {{ $reservation ? 'disabled' : '' }}>
                                @if($reservation)
                                    <input type="hidden" name="end_date" value="{{ $reservation->end_date->format('Y-m-d') }}">
                                @endif
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="pickup_location" class="form-label">Pickup Location</label>
                            <input type="text" class="form-control @error('pickup_location') is-invalid @enderror" 
                                   id="pickup_location" name="pickup_location" 
                                   value="{{ old('pickup_location', $reservation?->pickup_location) }}" required>
                            @error('pickup_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="return_location" class="form-label">Return Location</label>
                            <input type="text" class="form-control @error('return_location') is-invalid @enderror" 
                                   id="return_location" name="return_location" 
                                   value="{{ old('return_location', $reservation?->return_location) }}" required>
                            @error('return_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3">{{ old('notes', $reservation?->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="card mb-3">
                            <div class="card-body">
                                <h6 class="card-title">Rental Summary</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">Duration: <span id="duration">0</span> days</p>
                                        <p class="mb-1">Daily Rate: $<span id="daily_rate">0.00</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1">Subtotal: $<span id="subtotal">0.00</span></p>
                                        <p class="mb-1">Tax (10%): $<span id="tax">0.00</span></p>
                                        <p class="mb-0"><strong>Total: $<span id="total">0.00</span></strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <a href="{{ route('agent.rentals.active') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Start Rental</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    const carSelect = document.getElementById('car_id');
    
    function calculateTotal() {
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        const selectedCar = carSelect.options[carSelect.selectedIndex];
        
        if (startDate && endDate && selectedCar) {
            const duration = Math.ceil((endDate - startDate) / (1000 * 60 * 60 * 24));
            const dailyRate = parseFloat(selectedCar.dataset.dailyRate);
            const subtotal = duration * dailyRate;
            const tax = subtotal * 0.1;
            const total = subtotal + tax;

            document.getElementById('duration').textContent = duration;
            document.getElementById('daily_rate').textContent = dailyRate.toFixed(2);
            document.getElementById('subtotal').textContent = subtotal.toFixed(2);
            document.getElementById('tax').textContent = tax.toFixed(2);
            document.getElementById('total').textContent = total.toFixed(2);
        }
    }

    startDateInput.addEventListener('change', calculateTotal);
    endDateInput.addEventListener('change', calculateTotal);
    carSelect.addEventListener('change', calculateTotal);

    // Calculate initial total if values are pre-filled (e.g., from reservation)
    calculateTotal();
});
</script>
@endpush
@endsection 