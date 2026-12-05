@extends('layouts.user.app')

@section('content')
@include('layouts.user.header', ['title' => __('messages.write_a_review'), 'breadcrumb' => __('messages.reviews')])
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">{{ __('messages.write_a_review') }}</h5>
                </div>
                <div class="card-body">
                    <!-- Car Details -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    @if($rental->car->images->first())
                                        <img src="{{ Storage::url($rental->car->images->first()->path) }}"
                                             class="img-fluid rounded"
                                             alt="{{ $rental->car->brand }} {{ $rental->car->model }}">
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <h5>{{ $rental->car->brand }} {{ $rental->car->model }}</h5>
                                    <p class="text-muted">{{ $rental->car->category->name }} • {{ $rental->car->year }}</p>
                                    <dl class="row mb-0">
                                        <dt class="col-sm-4">Rental Period:</dt>
                                        <dd class="col-sm-8">
                                            {{ $rental->start_date->format('M d, Y') }} -
                                            {{ $rental->end_date->format('M d, Y') }}
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('user.reviews.store', $rental) }}" method="POST">
                        @csrf

                        <!-- Star Rating -->
                        <div class="mb-4">
                            <label class="form-label">{{ __('messages.rating') }}</label>
                            <div class="star-rating">
                                <div class="d-flex justify-content-center">
                                    @for($i = 5; $i >= 1; $i--)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input visually-hidden"
                                                   type="radio"
                                                   name="rating"
                                                   id="rating{{ $i }}"
                                                   value="{{ $i }}"
                                                   {{ old('rating') == $i ? 'checked' : '' }}
                                                   required>
                                            <label class="form-check-label star-label" for="rating{{ $i }}">
                                                <i class="fas fa-star"></i>
                                            </label>
                                        </div>
                                    @endfor
                                </div>
                                @error('rating')
                                    <div class="text-danger text-center mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Review Comment -->
                        <div class="mb-4">
                            <label for="comment" class="form-label">{{ __('messages.your_review') }}</label>
                            <textarea class="form-control @error('comment') is-invalid @enderror"
                                      id="comment"
                                      name="comment"
                                      rows="4"
                                      placeholder="{{ __('messages.share_your_experience') }}"
                                      required>{{ old('comment') }}</textarea>
                            @error('comment')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">
                                {{ __('messages.minimum_10_characters') }}
                            </div>
                        </div>

                        <div class="text-end">
                            <a href="{{ route('user.rentals.show', $rental) }}" class="btn btn-secondary">{{ __('messages.cancel') }}</a>
                            <button type="submit" class="btn btn-primary">{{ __('messages.submit_review') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
.star-rating .star-label {
    color: #ccc;
    font-size: 24px;
    cursor: pointer;
    padding: 0 5px;
}

.star-rating .form-check-input:checked ~ .star-label,
.star-rating .form-check-input:hover ~ .star-label {
    color: #ffc107;
}

.star-rating .form-check-inline:hover .star-label,
.star-rating .form-check-inline:hover ~ .form-check-inline .star-label {
    color: #ffc107;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const starLabels = document.querySelectorAll('.star-label');

    starLabels.forEach(label => {
        label.addEventListener('mouseover', function() {
            const radio = this.previousElementSibling;
            const stars = document.querySelectorAll('.star-label');
            let highlight = true;

            stars.forEach(star => {
                if (highlight) {
                    star.style.color = '#ffc107';
                } else {
                    star.style.color = '#ccc';
                }
                if (star === this) highlight = false;
            });
        });

        label.addEventListener('mouseout', function() {
            const stars = document.querySelectorAll('.star-label');
            stars.forEach(star => {
                const radio = star.previousElementSibling;
                star.style.color = radio.checked ? '#ffc107' : '#ccc';
            });
        });
    });
});
</script>
@endsection