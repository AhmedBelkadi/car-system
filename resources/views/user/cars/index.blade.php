@extends('layouts.user.app')

@section('content')
@include('layouts.user.header', ['title' => 'Cars', 'breadcrumb' => 'Available Cars'])



<x-rent-car-section
    title="Find Your Car"
    subtitle="03"
    :cars="$carsArray"
    :categories="$categories"
    :brands="$brands"
/>

@endsection
