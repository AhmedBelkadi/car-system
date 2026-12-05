<?php

namespace App\Http\Controllers\User;

use App\Models\Post;
use App\Http\Controllers\Controller;
use App\Services\SeoService;

class BlogController extends Controller
{

    protected $seoService;

    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
    }

    public function index()
    {
        $this->seoService->setDefaultSeo();

        $posts = Post::published()
            ->orderBy('published_at', 'desc')
            ->paginate(10);

        return view('user.blog.index', compact('posts'));
    }

    public function show(Post $post)
    {
        $this->seoService->setBlogPostSeo($post);

            if (!$post->is_published || $post->published_at > now()) {
            abort(404);
        }

        // Get the previous post
        $previousPost = Post::published()
            ->where('published_at', '<', $post->published_at)
            ->orderBy('published_at', 'desc')
            ->first();

        // Get the next post
        $nextPost = Post::published()
            ->where('published_at', '>', $post->published_at)
            ->orderBy('published_at', 'asc')
            ->first();

        return view('user.blog.show', compact('post', 'previousPost', 'nextPost'));
    }
} 