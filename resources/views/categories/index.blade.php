@extends('layouts.app')
@section('title','Categories')
@section('content')
    <h1 class="text-xl mb-4">Categories</h1>
    <a href="{{ route('categories.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 mb-4 inline-block">+ Add Category</a>
    <table class="w-full border-collapse bg-white shadow rounded">
        <thead>
        <tr class="bg-gray-100">
            <th class="border px-4 py-2 text-left">Name</th>
            <th class="border px-4 py-2 text-left">Slug</th>
            <th class="border px-4 py-2 text-center">Products</th>
            <th class="border px-4 py-2 text-center">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse($categories as $category)
            <tr>
                <td class="border px-4 py-2">{{ $category->name }}</td>
                <td class="border px-4 py-2">{{ $category->slug }}</td>
                <td class="border px-4 py-2 text-center">{{ $category->products_count }}</td>
                <td class="border px-4 py-2 text-center">
                    <a href="{{ route('categories.edit', $category->id) }}" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Edit</a>
                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-center py-4 text-gray-500">No categories found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
@endsection
