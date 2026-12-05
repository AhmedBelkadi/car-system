@extends('layouts.user.app')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description)

@section('content')
@include('layouts.user.header', ['title' => $page->banner_title ?? $page->title, 'breadcrumb' => 'Our Services'])

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if($page->banner_description)
                <div class="text-center mb-5">
                    <p class="lead">{{ $page->banner_description }}</p>
                </div>
            @endif

            @if($page->main_content)
                <div class="content mb-5">
                    <p>{{ $page->main_content }}</p>
                </div>
            @endif

            @if($page->sections)
                <div class="row">
                    @foreach($page->getFormattedSections() as $section)
                        <div class="col-lg-6 mb-4">
                            <div class="service-box">
                                <h3 class="h4 text-primary mb-3">{{ $section['title'] }}</h3>
                                <p class="mb-0">{{ $section['description'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .content {
        line-height: 1.8;
    }
    .content p {
        margin-bottom: 1.5rem;
    }
    .service-box {
        padding: 2rem;
        margin-bottom: 2rem;
        border-radius: 10px;
        background: #f8f9fa;
        height: 100%;
        transition: all 0.3s ease;
    }
    .service-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .lead {
        font-size: 1.25rem;
        font-weight: 300;
    }
</style>
@endpush
