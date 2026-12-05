@extends('layouts.user.app')

@section('meta')
    @include('partials.meta')
@endsection

@section('content')
@include('layouts.user.header', [
    'title' => $post->title,
    'breadcrumb' => __('messages.blog')
])

<div class="container py-5">
    <!-- Hero Section -->
    @if($post->image)
        <div class="position-relative mb-5">
            <div class="ratio ratio-21x9 bg-dark">
                <img src="{{ Storage::url($post->image) }}" 
                     class="object-fit-cover opacity-75" 
                     alt="{{ $post->title }}"
                     loading="lazy">
            </div>
            <div class="position-absolute bottom-0 start-0 w-100 p-4 text-center text-white">
                <h1 class="display-4 fw-bold mb-3">{{ $post->title }}</h1>
            </div>
        </div>
    @else
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold mb-3">{{ $post->title }}</h1>
        </div>
    @endif

    <!-- Meta Information -->
    <div class="d-flex flex-wrap align-items-center text-muted mb-4">
        <div class="me-4">
            <i class="far fa-calendar-alt me-2"></i>
            {{ $post->published_at->format('M d, Y') }}
        </div>
        @if($post->author)
            <div class="me-4">
                <i class="far fa-user me-2"></i>
                {{ $post->author->name }}
            </div>
        @endif
        <div class="me-4">
            <i class="far fa-clock me-2"></i>
            {{ $post->published_at->diffForHumans() }}
        </div>
    </div>

    <!-- Excerpt -->
    @if($post->excerpt)
        <div class="bg-light p-4 border-start border-4 border-primary mb-4">
            <p class="lead text-muted mb-0">{{ $post->excerpt }}</p>
        </div>
    @endif

    <!-- Content -->
    <div class="blog-content mb-5">
        {!! $post->content !!}
    </div>



    <!-- Share Buttons -->
    <div class="border-top pt-4 mb-4">
        <h5 class="mb-3">
            <i class="fas fa-share-alt text-primary me-2"></i>
            {{ __('messages.share_this_post') }}
        </h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $post->slug)) }}&text={{ urlencode($post->title) }}" 
               class="btn btn-primary" 
               target="_blank">
                <i class="fab fa-twitter me-2"></i>
                Twitter
            </a>
            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $post->slug)) }}" 
               class="btn btn-primary" 
               target="_blank">
                <i class="fab fa-facebook-f me-2"></i>
                Facebook
            </a>
            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('blog.show', $post->slug)) }}&title={{ urlencode($post->title) }}" 
               class="btn btn-primary" 
               target="_blank">
                <i class="fab fa-linkedin-in me-2"></i>
                LinkedIn
            </a>
        </div>
    </div>

    <!-- Navigation -->
    <div class="border-top pt-4">
        <div class="d-flex justify-content-between align-items-center">
            @if($previousPost)
                <a href="{{ route('blog.show', $previousPost->slug) }}" 
                   class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i>
                    {{ $previousPost->title }}
                </a>
            @else
                <div></div>
            @endif

            @if($nextPost)
                <a href="{{ route('blog.show', $nextPost->slug) }}" 
                   class="btn btn-outline-primary">
                    {{ $nextPost->title }}
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            @endif
        </div>
    </div>
</div>

@endsection

@section('styles')
<style>
    /* Only keeping minimal custom styles that can't be achieved with Bootstrap */
    .blog-content img {
        max-width: 100%;
        height: auto;
        margin: 1.5rem 0;
    }

    .object-fit-cover {
        object-fit: cover;
    }
</style>
@endsection
