<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Page;

class ContactController extends Controller
{
    public function index()
    {
        $page = Page::where('slug', 'contact')->active()->firstOrFail();
        return view('user.contact', compact('page'));
    }
} 