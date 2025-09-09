<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    protected $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->paginate(20);
        return view('categories.index', compact('categories'));
    }
    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:categories,name',
            'slug' => 'nullable|string|max:150|unique:categories,slug',
        ]);

        try {
            $this->service->createCategory($data);
            return redirect()->route('categories.index')->with('success', 'Category created.');
        } catch (\Exception $e) {
            return redirect()->route('categories.index')->with('error', 'Failed to create category. Please try again.');
        }
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150', Rule::unique('categories','name')->ignore($category->id)],
            'slug' => ['nullable', 'string', 'max:150', Rule::unique('categories','slug')->ignore($category->id)],
        ]);

        try {
            $this->service->updateCategory($category, $data);
            return redirect()->route('categories.index')->with('success', 'Category updated.');
        } catch (\Exception $e) {
            return redirect()->route('categories.index')->with('error', 'Failed to update category. Please try again.');
        }
    }

    public function destroy(Category $category)
    {
        if (! $this->service->deleteCategory($category)) {
            return redirect()->route('categories.index')->with('error', 'Cannot delete this category because it is assigned to some products.');
        }

        return redirect()->route('categories.index')->with('success', 'Category deleted.');
    }
}
