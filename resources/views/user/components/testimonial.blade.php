<!-- resources/views/components/testimonial.blade.php -->

<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="display-1 text-primary text-center">05</h1>
        <h1 class="display-4 text-uppercase text-center mb-5">Our Client's Say</h1>
        <div class="owl-carousel testimonial-carousel">
            @foreach ($testimonials as $testimonial)
                <div class="testimonial-item d-flex flex-column justify-content-center px-4">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <img class="img-fluid ml-n4" src="{{ asset('assets/img/' . $testimonial['image']) }}" alt="">
                        <h1 class="display-2 text-white m-0 fa fa-quote-right"></h1>
                    </div>
                    <h4 class="text-uppercase mb-2">{{ $testimonial['name'] }}</h4>
                    <i class="mb-2">{{ $testimonial['profession'] }}</i>
                    <p class="m-0">{{ $testimonial['message'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</div>
