@csrf
<div class="grid grid-cols-1 gap-4">
    <label class="block">
        <span class="text-sm font-medium">Title</span>
        <input type="text" name="title" value="{{ old('title', $product->title ?? '') }}" class="mt-1 block w-full rounded border border-gray-300 bg-white text-gray-900 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        @error('title')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </label>

    <label class="block">
        <span class="text-sm font-medium">SKU</span>
        <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" class="mt-1 block w-full rounded border border-gray-300 bg-white text-gray-900 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @error('sku')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </label>

    <label class="block">
        <span class="text-sm font-medium">Price</span>
        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price ?? 0) }}" class="mt-1 block w-full rounded border border-gray-300 bg-white text-gray-900 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        @error('price')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </label>

    <label class="block">
        <span class="text-sm font-medium">Description</span>
        <textarea name="description" rows="4" class="mt-1 block w-full rounded border border-gray-300 bg-white text-gray-900 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </label>

    <label class="block">
        <span class="text-sm font-medium">Image</span>
        <input type="file" name="image" class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 bg-white text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        @if(!empty($product->image ?? null))
            <img src="{{ asset('storage/' . $product->image) }}" class="mt-2 h-20 object-contain">
        @endif
        @error('image')
        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </label>

    <label class="block">
        <span class="text-sm font-medium">Categories</span>
        <select name="categories[]" multiple
                class="mt-1 block w-full rounded border border-gray-300 bg-white text-gray-900 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @if(in_array($cat->id, old('categories', isset($product) ? $product->categories->pluck('id')->toArray() : []))) selected @endif>{{ $cat->name }}</option>
            @endforeach
        </select>
        <p class="text-xs text-gray-500 mt-1">Hold Ctrl/Cmd to select multiple</p>
    </label>

    <div class="flex justify-end">
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Save</button>
    </div>
</div>
