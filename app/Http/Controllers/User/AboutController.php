<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Page;

class AboutController extends Controller
{
    public function index()
    {
        $page = Page::where('slug', 'about')->active()->firstOrFail();
        return view('user.about', compact('page'));
    }

    public function home()
    {
        return view('user.home');
    }
}
