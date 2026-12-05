@extends('layouts.user.app')

@section('content')

    <!-- Carousel Start -->
    <div class="container-fluid p-0" style="margin-bottom: 90px;">
        <div id="header-carousel" class="carousel slide" data-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="{{ asset('assets') }}/img/carousel-1.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase mb-md-3">{{ __('messages.rent_a_car') }}</h4>
                            <h1 class="display-1 text-white mb-md-4">{{ __('messages.best_rental_cars') }}</h1>
                            <a href="" class="btn btn-primary py-md-3 px-md-5 mt-2">{{ __('messages.reserve_now') }}</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="{{ asset('assets') }}/img/carousel-2.jpg" alt="Image">
                    <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                        <div class="p-3" style="max-width: 900px;">
                            <h4 class="text-white text-uppercase mb-md-3">{{ __('messages.rent_a_car') }}</h4>
                            <h1 class="display-1 text-white mb-md-4">{{ __('messages.quality_cars') }}</h1>
                            <a href="" class="btn btn-primary py-md-3 px-md-5 mt-2">{{ __('messages.reserve_now') }}</a>
                        </div>
                    </div>
                </div>
            </div>
            <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
                <div class="btn btn-dark" style="width: 45px; height: 45px;">
                    <span class="carousel-control-prev-icon mb-n2"></span>
                </div>
            </a>
            <a class="carousel-control-next" href="#header-carousel" data-slide="next">
                <div class="btn btn-dark" style="width: 45px; height: 45px;">
                    <span class="carousel-control-next-icon mb-n2"></span>
                </div>
            </a>
        </div>
    </div>
    <!-- Carousel End -->


    <!-- About Start -->
    @php
        $features = [
            [
                'bg' => 'bg-light',
                'icon' => 'fa-headset',
                'text' => __('messages.support_24_7'),
            ],
            [
                'bg' => 'bg-secondary',
                'icon' => 'fa-car',
                'text' => __('messages.car_reservation_anytime'),
                'textColor' => 'text-light',
            ],
            [
                'bg' => 'bg-light',
                'icon' => 'fa-map-marker-alt',
                'text' => __('messages.pickup_locations'),
            ],
        ];
    @endphp

    <x-about-section
        title="{{ __('messages.welcome') }}"
        subtitle="01"
        image="{{ asset('assets/img/about.png') }}"
        description="{{ __('messages.about_description') }}"
        :features="$features"
    />

    <!-- About End -->


    <!-- Services Start -->
    <x-services-section
        title="{{ __('messages.our_services') }}"
        subtitle="02"
        :services="[
        ['icon' => 'fa-taxi', 'title' => __('messages.car_rental')],
        ['icon' => 'fa-money-check-alt', 'title' => __('messages.car_financing'), 'active' => true],
        ['icon' => 'fa-car', 'title' => __('messages.car_inspection')],
        ['icon' => 'fa-cogs', 'title' => __('messages.auto_repairing')],
        ['icon' => 'fa-spray-can', 'title' => __('messages.auto_painting')],
        ['icon' => 'fa-pump-soap', 'title' => __('messages.auto_cleaning')]
    ]"
    />
    <!-- Services End -->




    <!-- Rent A Car Start -->
    <x-rent-car-section
        title="Find Your Car"
        subtitle="03"
        :cars="$carsArray"
    />
    <!-- Rent A Car End -->


    @php
        $team = [
            [
                'name' => 'Ahmed Belkadi',
                'designation' => 'Developer',
                'image' => 'assets/img/team-1.jpg',
                'twitter' => '#',
                'facebook' => '#',
                'linkedin' => '#',
            ],
            [
                'name' => 'Yassir H.',
                'designation' => 'Designer',
                'image' => 'assets/img/team-2.jpg',
                'twitter' => '#',
                'facebook' => '#',
                'linkedin' => '#',
            ],
            // more team members...
        ];
    @endphp

    <x-team-section :members="$team" />




    <x-testimonial :testimonials="[
    ['name' => 'John Doe', 'profession' => 'Developer', 'message' => 'Great service!', 'image' => 'testimonial-1.jpg'],
    ['name' => 'Jane Smith', 'profession' => 'Designer', 'message' => 'Loved working with them!', 'image' => 'testimonial-2.jpg'],
    ['name' => 'Ali Ahmed', 'profession' => 'Engineer', 'message' => 'Very professional.', 'image' => 'testimonial-3.jpg'],
    ['name' => 'Sara Amine', 'profession' => 'Photographer', 'message' => 'Highly recommend.', 'image' => 'testimonial-4.jpg']
    ]" />



    <!-- Contact Start -->
    <x-contact-form />
    <!-- Contact End -->



@endsection
