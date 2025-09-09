@extends('layouts.app')
@section('title','Edit Category')
@section('content')
    <h1 class="text-xl mb-4">Edit Category</h1>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="bg-white p-4 rounded shadow">
        @method('PUT')
        @include('categories._form')
    </form>
@endsection
