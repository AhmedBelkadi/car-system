@extends('layouts.user.app')

@section('meta')
    @include('partials.meta')
@endsection

@section('content')
@include('layouts.user.header', [
  'title' => __('messages.our_blog'),
  'breadcrumb' => __('messages.discover_the_latest_news_tips_and_insights_about_car_rentals_and_automotive_industry')
])
<div class="container py-5">
    <!-- Featured Post -->
    @if($posts->count() > 0)
        <div class="row mb-5">
            <div class="col-12">
                <div class="card border-0 bg-white rounded-4 shadow-lg position-relative overflow-hidden featured-post-card">
                    <div class="row g-0">
                        <div class="col-lg-6 position-relative overflow-hidden">
                            @if($posts[0]->image)
                                <div class="image-container position-relative">
                                    <!-- Placeholder -->
                                    <img src="{{ asset('assets/img/placeholder.svg') }}" 
                                         class="placeholder-image" 
                                         alt="Loading..."
                                         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                                    
                                    <!-- Actual image -->
                                    <img src="{{ Storage::url($posts[0]->image) }}" 
                                         class="main-image" 
                                         alt="{{ $posts[0]->title }}"
                                         loading="lazy"
                                         onload="this.previousElementSibling.style.display='none'"
                                         onerror="this.previousElementSibling.style.display='block'"
                                         style="min-height: 400px;">
                                </div>
                            @endif
                            <div class="position-absolute top-0 start-0 p-4">
                                <span class="badge bg-primary rounded-pill px-3 py-2 fw-semibold">Featured</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card-body p-4 p-lg-5">
                                <div class="mb-4">
                                    <div class="d-flex align-items-center text-muted mb-2">
                                        <i class="far fa-calendar-alt me-2"></i>
                                        <span class="fw-medium">{{ $posts[0]->published_at->format('M d, Y') }}</span>
                                    </div>
                                </div>
                                <h2 class="card-title display-6 fw-bold mb-4 lh-sm">
                                    <a href="{{ route('blog.show', $posts[0]->slug) }}" 
                                       class="text-decoration-none text-dark stretched-link">
                                        {{ $posts[0]->title }}
                                    </a>
                                </h2>
                                <p class="card-text lead mb-4 text-muted">{{ Str::limit($posts[0]->excerpt, 150) }}</p>
                                <div class="mt-auto">
                                    <a href="{{ route('blog.show', $posts[0]->slug) }}" 
                                       class="btn btn-primary btn-lg rounded-pill px-4">
                                        Read Article
                                        <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Rest of the Posts -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
            @foreach($posts->skip(1) as $post)
                <div class="col">
                    <article class="card h-100 border-0 bg-white rounded-4 shadow-hover post-card">
                        @if($post->image)
                            <div class="position-relative overflow-hidden" style="border-radius: 1rem 1rem 0 0;">
                                <div class="image-container position-relative">
                                    <!-- Placeholder -->
                                    <img src="{{ asset('assets/img/placeholder.svg') }}" 
                                         class="placeholder-image" 
                                         alt="Loading..."
                                         style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">
                                    
                                    <!-- Actual image -->
                                    <img src="{{ Storage::url($post->image) }}" 
                                         class="main-image" 
                                         alt="{{ $post->title }}"
                                         loading="lazy"
                                         onload="this.previousElementSibling.style.display='none'"
                                         onerror="this.previousElementSibling.style.display='block'"
                                         style="height: 240px; object-fit: cover;">
                                </div>
                                <div class="position-absolute bottom-0 start-0 w-100 p-3" 
                                     style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                                    <div class="d-flex align-items-center">
                                        <span class="badge bg-primary rounded-pill px-3 py-2 fw-semibold">Blog</span>
                                        <small class="text-white ms-2">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            {{ $post->published_at->format('M d, Y') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <div class="card-body p-4">
                            <h3 class="card-title h4 fw-bold mb-3 lh-base">
                                <a href="{{ route('blog.show', $post->slug) }}" 
                                   class="text-decoration-none text-dark stretched-link">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="card-text text-muted mb-0">
                                {{ Str::limit($post->excerpt, 120) }}
                            </p>
                        </div>
                        
                        <div class="card-footer bg-transparent border-top-0 p-4 pt-0">
                            <div class="d-flex align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $post->published_at->diffForHumans() }}
                                </small>
                                <a href="{{ route('blog.show', $post->slug) }}" 
                                   class="ms-auto btn btn-link text-primary p-0 fw-medium">
                                    Read More
                                    <i class="fas fa-arrow-right ms-2"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($posts->hasPages())
            <div class="d-flex justify-content-center">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                    <i class="fas fa-newspaper fa-2x text-primary"></i>
                </div>
            </div>
            <h2 class="h3 fw-bold text-dark mb-3">{{ __('messages.no_blog_posts_found') }}</h2>
            <p class="text-muted mb-4">{{ __('messages.we_re_working_on_creating_amazing_content_for_you') }}</p>
            <a href="{{ route('home.index') }}" class="btn btn-primary rounded-pill px-4">
                {{ __('messages.return_home') }}
                <i class="fas fa-home ms-2"></i>
            </a>
        </div>
    @endif
</div>

@endsection 

@section('styles')
<style>
    .py-6 {
        padding-top: 4rem;
        padding-bottom: 4rem;
    }
    
    .text-white-75 {
        color: rgba(255, 255, 255, 0.75);
    }
    
    .featured-post-card {
        transition: transform 0.3s ease;
    }
    
    .featured-post-card:hover {
        transform: translateY(-5px);
    }
    
    .post-card {
        transition: all 0.3s ease;
    }
    
    .shadow-hover {
        box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075);
    }
    
    .post-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2.5rem rgba(0,0,0,0.1)!important;
    }
    
    .rounded-4 {
        border-radius: 1rem;
    }
    
    .animate-up {
        animation: fadeInUp 0.6s ease-out;
    }
    
    .animate-up-delay {
        animation: fadeInUp 0.6s ease-out 0.2s both;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .object-fit-cover {
        object-fit: cover;
    }

    /* Image container and placeholder styles */
    .image-container {
        position: relative;
        width: 100%;
        overflow: hidden;
    }

    .image-container img {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .placeholder-image {
        background-color: #f0f0f0;
        animation: pulse 1.5s infinite;
    }

    @keyframes pulse {
        0% { opacity: 0.6; }
        50% { opacity: 0.8; }
        100% { opacity: 0.6; }
    }
</style>
@endsection 