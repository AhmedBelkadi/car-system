<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function edit($id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'banner_title' => ['nullable', 'string', 'max:255'],
            'banner_description' => ['nullable', 'string'],
            'main_content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
            'sections' => ['nullable', 'array'],
            'sections.*.title' => ['required_with:sections', 'string', 'max:255'],
            'sections.*.description' => ['required_with:sections', 'string'],
            'contact_info' => ['nullable', 'array'],
            'contact_info.address' => ['nullable', 'string'],
            'contact_info.phone' => ['nullable', 'string'],
            'contact_info.email' => ['nullable', 'email'],
            'contact_info.hours' => ['nullable', 'string'],
        ]);

        $data = $request->except(['sections', 'contact_info']);
        
        if ($request->has('sections')) {
            $data['sections'] = array_values($request->sections);
        }
        
        if ($request->has('contact_info')) {
            $data['contact_info'] = $request->contact_info;
        }

        $page->update($data);

        return redirect()->route('admin.pages.index')
            ->with('success', __('messages.updated_successfully', ['resource' => 'Page']));
    }
} 