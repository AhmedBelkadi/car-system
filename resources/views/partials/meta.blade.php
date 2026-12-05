@if(isset($post))
    <title>{{ $post->meta_title }} | {{ setting('site_name') }}</title>
    <meta name="description" content="{{ $post->meta_description }}">
    @if($post->meta_keywords)
        <meta name="keywords" content="{{ $post->meta_keywords }}">
    @endif

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $post->meta_title }}">
    <meta property="og:description" content="{{ $post->meta_description }}">
    @if($post->image)
        <meta property="og:image" content="{{ url($post->image) }}">
    @endif

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $post->meta_title }}">
    <meta name="twitter:description" content="{{ $post->meta_description }}">
    @if($post->image)
        <meta name="twitter:image" content="{{ url($post->image) }}">
    @endif

    <!-- JSON-LD -->
    <script type="application/ld+json">
        {!! json_encode($post->json_ld) !!}
    </script>
@else
    <title>Blog | {{ setting('site_name') }}</title>
    <meta name="description" content="Read our latest blog posts and articles about {{ setting('site_name') }}">
@endif

<!-- Canonical URL -->
<link rel="canonical" href="{{ url()->current() }}" /> 