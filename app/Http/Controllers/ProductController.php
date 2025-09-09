<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    protected $service;

    public function __construct(ProductService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $products = Product::with('categories')->latest()->paginate(12);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'sku'   => 'nullable|string|max:100|unique:products,sku',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
        ]);

        try {
            $this->service->createProduct($data);
            return redirect()->route('products.index')->with('success','Product created successfully.');
        } catch (\Exception $e) {
            return redirect()->route('products.index')->with('error','Failed to create product. Please try again.');
        }
    }

    public function show(Product $product)
    {
        $product->load('categories');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        $product->load('categories');
        return view('products.edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'sku'   => ['nullable','string','max:100', Rule::unique('products','sku')->ignore($product->id)],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|max:2048',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
        ]);

        try {
            $this->service->updateProduct($product, $data);
            return redirect()->route('products.index')->with('success','Product updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('products.index')->with('error','Failed to update product. Please try again.');
        }
    }

    public function destroy(Product $product)
    {
        if (! $this->service->deleteProduct($product)) {
            return redirect()->route('products.index')->with('error','Failed to delete product. Please try again.');
        }

        return redirect()->route('products.index')->with('success','Product deleted.');
    }
}
