<x-app-layout title="Edit Menu">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Edit Menu</h1>
            <p class="text-sm text-stone-500">Perbarui detail, harga, atau foto menu.</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
            &larr; Kembali ke Daftar Menu
        </a>
    </x-slot>

    <div class="max-w-2xl bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="category_id" class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                >
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name" class="block text-sm font-medium text-stone-700 mb-1">Nama Menu</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    required
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="price" class="block text-sm font-medium text-stone-700 mb-1">Harga (Rp)</label>
                <input
                    id="price"
                    type="number"
                    name="price"
                    value="{{ old('price', (int) $product->price) }}"
                    min="0"
                    step="100"
                    required
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                >
                @error('price')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-stone-700 mb-1">Foto Menu</label>
                @if ($product->image)
                    <div class="mb-3 flex items-center gap-4">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-16 h-16 rounded-lg object-cover border border-stone-200">
                        <label class="inline-flex items-center gap-2 text-xs text-red-600 cursor-pointer">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-stone-300 text-red-600 focus:ring-red-500">
                            <span>Hapus foto saat ini</span>
                        </label>
                    </div>
                @endif
                <input
                    id="image"
                    type="file"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp"
                    class="block w-full text-sm text-stone-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100"
                >
                <p class="mt-1 text-xs text-stone-500">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2MB.</p>
                @error('image')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-1">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_available" value="0">
                    <input
                        type="checkbox"
                        name="is_available"
                        value="1"
                        @checked(old('is_available', $product->is_available ? '1' : '0') == '1')
                        class="rounded border-stone-300 text-amber-600 focus:ring-amber-500"
                    >
                    <span class="text-sm font-medium text-stone-700">Tersedia di Kasir POS</span>
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-3 border-t border-stone-100">
                <a href="{{ route('products.index') }}" class="px-4 py-2 rounded-lg border border-stone-300 text-sm font-medium text-stone-700 hover:bg-stone-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
