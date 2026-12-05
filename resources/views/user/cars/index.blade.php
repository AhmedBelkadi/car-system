@extends('layouts.user.app')

@section('content')


@include('layouts.user.header', ['title' => __('messages.cars'), 'breadcrumb' => __('messages.available_cars')])

    <x-rent-car-section
        title="{{ __('messages.find_your_car') }}"
        subtitle="03"
        :categories="$categories"
        :cars="$carsArray"
        :brands="$brands"
    />

@endsection


