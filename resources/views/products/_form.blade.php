@php
    $inputClass = 'mt-1 w-full rounded border border-gray-300 px-3 py-2 focus:border-indigo-500 focus:outline-none';
@endphp

<div class="mb-4">
    <label for="name" class="block text-sm font-medium">Nama Produk</label>
    <input type="text" id="name" name="name" maxlength="100"
           value="{{ old('name', $product->name ?? '') }}" class="{{ $inputClass }}">
    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-4">
    <label for="description" class="block text-sm font-medium">Deskripsi (opsional)</label>
    <textarea id="description" name="description" rows="4"
              class="{{ $inputClass }}">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
</div>

<div class="mb-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div>
        <label for="price" class="block text-sm font-medium">Harga</label>
        <input type="number" id="price" name="price" step="0.01" min="0"
               value="{{ old('price', $product->price ?? '') }}" class="{{ $inputClass }}">
        @error('price') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="stock" class="block text-sm font-medium">Stok</label>
        <input type="number" id="stock" name="stock" min="0"
               value="{{ old('stock', $product->stock ?? 0) }}" class="{{ $inputClass }}">
        @error('stock') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="flex gap-2">
    <button type="submit" class="rounded bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">Simpan</button>
    <a href="{{ route('products.index') }}" class="rounded bg-gray-200 px-4 py-2 hover:bg-gray-300">Batal</a>
</div>