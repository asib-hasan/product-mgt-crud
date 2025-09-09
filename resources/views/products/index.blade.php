@extends('layouts.app')
@section('title','Products')
@section('content')
    <div class="flex items-center justify-between mb-4">
        <h1 class="text-2xl font-semibold">Products</h1>
        <div class="space-x-2">
            <a href="{{ route('products.create') }}" class="inline-block px-4 py-2 bg-indigo-600 text-white rounded">New Product</a>
            <a href="{{ route('categories.index') }}" class="inline-block px-4 py-2 border rounded">Manage Categories</a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($products as $product)
            <div class="bg-white p-4 rounded shadow">
                <div class="h-40 mb-3 bg-gray-100 flex items-center justify-center overflow-hidden">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->title }}" class="object-contain h-full w-full">
                    @else
                        <span class="text-sm text-gray-400">No image</span>
                    @endif
                </div>
                <h2 class="font-semibold">{{ $product->title }}</h2>
                <p class="text-sm text-gray-500">{{ Str::limit($product->description, 80) }}</p>
                <div class="mt-2 flex items-center justify-between">
                    <div>
                        @foreach($product->categories as $cat)
                            <span class="text-xs px-2 py-0.5 mr-1 bg-indigo-50 text-indigo-700 rounded">{{ $cat->name }}</span>
                        @endforeach
                    </div>
                    <div class="text-lg font-bold">${{ number_format($product->price,2) }}</div>
                </div>

                <div class="mt-3 flex justify-between">
                    <a href="{{ route('products.show', $product) }}" class="text-sm">View</a>
                    <div class="space-x-2">
                        <a href="{{ route('products.edit', $product) }}" class="text-sm text-indigo-600">Edit</a>
                        <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete product?');">
                            @csrf @method('DELETE')
                            <button class="text-sm text-red-600">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
@endsection
