<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', 'Product Management - Home')</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
<nav class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <a href="{{ route('products.index') }}" class="font-bold text-lg">Product Management</a>
        <div class="space-x-3">
            <a class="text-sm" href="{{ route('products.index') }}">Products</a>
            <a class="text-sm" href="{{ route('categories.index') }}">Categories</a>
        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto p-4">
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-800 rounded">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-black-700 px-4 py-2 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    @yield('content')
</main>
</body>
</html>
