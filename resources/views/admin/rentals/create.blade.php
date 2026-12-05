@extends('layouts.app')

@section('content')
<!-- <div class="container"> -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('messages.create_new_rental') }}</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.rentals.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="user_id" class="form-label">{{ __('messages.customer') }}</label>
                            <select class="custom-select @error('user_id') is-invalid @enderror" 
                                    id="user_id" name="user_id" required>
                                <option value="">{{ __('messages.select_customer') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="car_id" class="form-label">{{ __('messages.car') }}</label>
                            <select class="custom-select @error('car_id') is-invalid @enderror" 
                                    id="car_id" name="car_id" required>
                                <option value="">{{ __('messages.select_car') }}</option>
                                @foreach($cars as $car)
                                    <option value="{{ $car->id }}" 
                                            {{ old('car_id') == $car->id ? 'selected' : '' }}
                                            data-daily-rate="{{ $car->daily_rate }}">
                                        {{ $car->brand }} {{ $car->model }} - {{ $car->license_plate }} 
                                        ({{ config('app.currency_symbol', '$') }}{{ number_format($car->daily_rate, 2) }}/{{ __('messages.day') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('car_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">{{ __('messages.start_date') }}</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                       id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="end_date" class="form-label">{{ __('messages.end_date') }}</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                       id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="pickup_location" class="form-label">{{ __('messages.pickup_location') }}</label>
                            <input type="text" class="form-control @error('pickup_location') is-invalid @enderror" 
                                   id="pickup_location" name="pickup_location" value="{{ old('pickup_location') }}" required>
                            @error('pickup_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="return_location" class="form-label">{{ __('messages.return_location') }}</label>
                            <input type="text" class="form-control @error('return_location') is-invalid @enderror" 
                                   id="return_location" name="return_location" value="{{ old('return_location') }}" required>
                            @error('return_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">{{ __('messages.notes') }}</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="card mb-3">
                            <div class="card-body">
                                <h6 class="card-title">{{ __('messages.rental_summary') }}</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">{{ __('messages.duration') }}: <span id="duration">0</span> {{ __('messages.days') }}</p>
                                        <p class="mb-1">{{ __('messages.daily_rate') }}: {{ config('app.currency_symbol', '$') }}<span id="daily_rate">0.00</span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p class="mb-1">{{ __('messages.subtotal') }}: {{ config('app.currency_symbol', '$') }}<span id="subtotal">0.00</span></p>
                                        <p class="mb-1">{{ __('messages.tax') }} (10%): {{ config('app.currency_symbol', '$') }}<span id="tax">0.00</span></p>
                                        <p class="mb-0"><strong>{{ __('messages.total') }}: {{ config('app.currency_symbol', '$') }}<span id="total">0.00</span></strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="text-end">
                            <a href="{{ route('admin.rentals.index') }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
                            <button type="submit" class="btn btn-primary">{{ __('messages.create_rental') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->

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
});
</script>
@endpush
@endsection 