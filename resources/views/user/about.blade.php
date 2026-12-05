@extends('layouts.user.app')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description)

@section('content')
    <!-- Page Header Start -->
    <div class="container-fluid page-header">
        <h1 class="display-3 text-uppercase text-white mb-3">{{ __('messages.about') }}</h1>
        <div class="d-inline-flex text-white">
            <h6 class="text-uppercase m-0"><a class="text-white" href="{{ route('home.index') }}">{{ __('messages.home') }}</a></h6>
            <h6 class="text-body m-0 px-3">/</h6>
            <h6 class="text-uppercase text-body m-0">{{ __('messages.about') }}</h6>
        </div>
    </div>
    <!-- Page Header End -->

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
        title="{{ __('messages.about_us') }}"
        subtitle="01"
        image="{{ asset('assets/img/about.png') }}"
        description="{{ __('messages.about_description') }}"
        :features="$features"
    />
    <!-- About End -->

    <!-- Banner Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row mx-0">
                <div class="col-lg-6 px-0">
                    <div class="px-5 bg-secondary d-flex align-items-center justify-content-between" style="height: 350px;">
                        <img class="img-fluid flex-shrink-0 ml-n5 w-50 mr-4" src="{{ asset('assets/img/banner-left.png') }}" alt="">
                        <div class="text-right">
                            <h3 class="text-uppercase text-light mb-3">{{ __('messages.want_to_rent') }}</h3>
                            <p class="mb-4">{{ __('messages.rent_description') }}</p>
                            <a class="btn btn-primary py-2 px-4" href="{{ route('cars.index') }}">{{ __('messages.start_now') }}</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 px-0">
                    <div class="px-5 bg-dark d-flex align-items-center justify-content-between" style="height: 350px;">
                        <div class="text-left">
                            <h3 class="text-uppercase text-light mb-3">{{ __('messages.looking_for_car') }}</h3>
                            <p class="mb-4">{{ __('messages.car_search_description') }}</p>
                            <a class="btn btn-primary py-2 px-4" href="{{ route('contact.index') }}">{{ __('messages.contact_us') }}</a>
                        </div>
                        <img class="img-fluid flex-shrink-0 mr-n5 w-50 ml-4" src="{{ asset('assets/img/banner-right.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner End -->

    <!-- Vendor Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="owl-carousel vendor-carousel">
                <div class="bg-light p-4">
                    <img src="{{ asset('assets/img/vendor-1.png') }}" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="{{ asset('assets/img/vendor-2.png') }}" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="{{ asset('assets/img/vendor-3.png') }}" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="{{ asset('assets/img/vendor-4.png') }}" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="{{ asset('assets/img/vendor-5.png') }}" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="{{ asset('assets/img/vendor-6.png') }}" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="{{ asset('assets/img/vendor-7.png') }}" alt="">
                </div>
                <div class="bg-light p-4">
                    <img src="{{ asset('assets/img/vendor-8.png') }}" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Vendor End -->

    @if($page->sections)
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                @foreach($page->getFormattedSections() as $section)
                    <div class="mb-5">
                        <h2 class="h3 text-primary mb-4">{{ $section['title'] }}</h2>
                        @if(strpos($section['description'], '•') !== false)
                            <ul class="list-unstyled">
                                @foreach(explode("\n", $section['description']) as $item)
                                    @if(trim($item))
                                        <li class="mb-2">
                                            <i class="fas fa-check text-primary mr-2"></i>
                                            {{ trim(str_replace('•', '', $item)) }}
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @else
                            <p>{{ $section['description'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
@endsection

@push('styles')
<style>
    .content {
        line-height: 1.8;
    }
    .content p {
        margin-bottom: 1.5rem;
    }
    .list-unstyled li {
        font-size: 1.1rem;
        line-height: 1.8;
    }
</style>
@endpush
