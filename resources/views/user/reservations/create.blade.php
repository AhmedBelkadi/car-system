@extends('layouts.user.app')

@section('content')
@include('layouts.user.header', ['title' => 'Make a Reservation', 'breadcrumb' => 'Reservations'])
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Make a Reservation</h5>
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
                                            <dt class="col-sm-4">Daily Rate:</dt>
                                            <dd class="col-sm-8">${{ number_format($car->daily_rate, 2) }}</dd>

                                            <dt class="col-sm-4">Transmission:</dt>
                                            <dd class="col-sm-8">{{ ucfirst($car->transmission) }}</dd>

                                            <dt class="col-sm-4">Fuel Type:</dt>
                                            <dd class="col-sm-8">{{ ucfirst($car->fuel_type) }}</dd>
                                        </dl>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                       id="start_date" name="start_date"
                                       value="{{ old('start_date') }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror"
                                       id="end_date" name="end_date"
                                       value="{{ old('end_date') }}"
                                       min="{{ date('Y-m-d') }}"
                                       required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                      
                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes (Optional)</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                      id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Price Summary -->
                        <div class="card mb-4">
                            <div class="card-body">
                                <h6 class="card-title">Price Summary</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-1">Duration: <span id="duration">0</span> days</p>
                                        <p class="mb-1">Daily Rate: ${{ number_format($car->daily_rate, 2) }}</p>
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
                            <a href="{{ route('cars.show', $car) }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Make Reservation</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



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
            const subtotal = duration * dailyRate;
            const tax = subtotal * 0.1;
            const total = subtotal + tax;

            document.getElementById('duration').textContent = duration;
            document.getElementById('subtotal').textContent = subtotal.toFixed(2);
            document.getElementById('tax').textContent = tax.toFixed(2);
            document.getElementById('total').textContent = total.toFixed(2);
        } else {
            document.getElementById('duration').textContent = '0';
            document.getElementById('subtotal').textContent = '0.00';
            document.getElementById('tax').textContent = '0.00';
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
});
</script>
@endsection
    