<x-app-layout title="Tambah Menu">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Tambah Menu Baru</h1>
            <p class="text-sm text-stone-500">Tambahkan produk kopi, minuman, atau camilan ke katalog.</p>
        </div>
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
            &larr; Kembali ke Daftar Menu
        </a>
    </x-slot>

    <div class="max-w-2xl bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        @if ($categories->isEmpty())
            <div class="rounded-lg bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800 mb-4">
                Anda belum memiliki kategori menu.
                <a href="{{ route('categories.create') }}" class="font-semibold underline">Tambah kategori terlebih dahulu</a> sebelum membuat produk.
            </div>
        @endif

        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="category_id" class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                <select
                    id="category_id"
                    name="category_id"
                    required
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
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
                    value="{{ old('name') }}"
                    required
                    placeholder="Contoh: Iced Cafe Latte"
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
                    value="{{ old('price') }}"
                    min="0"
                    step="100"
                    required
                    placeholder="25000"
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                >
                @error('price')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="image" class="block text-sm font-medium text-stone-700 mb-1">Foto Menu (Opsional)</label>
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
                        @checked(old('is_available', '1') == '1')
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
                    Simpan Menu
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
