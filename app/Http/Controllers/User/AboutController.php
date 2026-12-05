<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\SeoService;

class AboutController extends Controller
{
    protected $seoService;

    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
    }

    public function index()
    {
        $this->seoService->setAboutSeo();
        $page = Page::where('slug', 'about')->active()->firstOrFail();
        return view('user.about', compact('page'));
    }

    public function home()
    {
        return view('user.home');
    }
}
