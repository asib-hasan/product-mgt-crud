@extends('layouts.app')
@section('title','Create Category')
@section('content')
    <h1 class="text-xl mb-4">Create Category</h1>

    <form action="{{ route('categories.store') }}" method="POST" class="bg-white p-4 rounded shadow">
        @include('categories._form')
    </form>
@endsection
