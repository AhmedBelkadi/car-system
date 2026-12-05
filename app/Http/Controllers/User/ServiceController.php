<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Page;

class ServiceController extends Controller
{
    public function index()
    {
        $page = Page::where('slug', 'services')->active()->firstOrFail();
        return view('user.services', compact('page'));
    }
} 