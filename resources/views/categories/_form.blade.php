@csrf
<div class="mb-4">
    <label for="name" class="block text-gray-700">Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', $category->name ?? '') }}" class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring" required>
    @error('name')
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="slug" class="block text-gray-700">Slug (optional)</label>
    <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug ?? '') }}" class="w-full border rounded px-3 py-2 mt-1 focus:outline-none focus:ring">
    @error('slug')
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="flex space-x-2">
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Save</button>
    <a href="{{ route('categories.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Cancel</a>
</div>
