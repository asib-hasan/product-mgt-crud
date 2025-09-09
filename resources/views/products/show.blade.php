@extends('layouts.app')
@section('title', 'Product Details')
@section('content')
    <h1 class="text-xl mb-4">Product Details</h1>
    <div class="bg-white p-4 rounded shadow">
        <p><strong>Name:</strong> {{ $product->title }}</p>
        <p><strong>Categories:</strong>
        @foreach($product->categories as $cat)
            <span class="text-xs px-2 py-0.5 mr-1 bg-indigo-50 text-indigo-700 rounded">{{ $cat->name }}</span>
        @endforeach
        </p>
        <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
        <p><strong>Description:</strong> {{ $product->description }}</p>

        @if($product->image)
            <p class="mt-4"><strong>Image:</strong></p>
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-48 h-48 object-cover mt-2">
        @endif
    </div>

    <div class="mt-4 flex space-x-2">
        <a href="{{ route('products.edit', $product->id) }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Edit</a>
        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Delete</button>
        </form>
        <a href="{{ route('products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Back</a>
    </div>
@endsection
