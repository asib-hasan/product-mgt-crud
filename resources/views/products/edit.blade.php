@extends('layouts.app')
@section('title','Edit Product')
@section('content')
    <h1 class="text-xl mb-4">Edit Product</h1>
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
        @csrf
        @method('PUT')
        @include('products._form', ['product' => $product])
    </form>
@endsection
