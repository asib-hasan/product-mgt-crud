@extends('layouts.app')
@section('title','Create Product')
@section('content')
    <h1 class="text-xl mb-4">Create Product</h1>
    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow">
        @include('products._form')
    </form>
@endsection
