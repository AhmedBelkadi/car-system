<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('cars')->latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', __('messages.created_successfully', ['resource' => 'Category']));
    }

    public function show(Category $category)
    {
        $category->load(['cars' => function ($query) {
            $query->latest();
        }]);
        return view('admin.categories.show', compact('category'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', __('messages.updated_successfully', ['resource' => 'Category']));
    }

    public function destroy(Category $category)
    {
        if ($category->cars()->exists()) {
            return back()->with('error', __('messages.category_has_cars'));
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', __('messages.deleted_successfully', ['resource' => 'Category']));
    }
} 