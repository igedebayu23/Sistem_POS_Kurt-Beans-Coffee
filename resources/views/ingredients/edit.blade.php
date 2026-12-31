<x-app-layout title="Edit Bahan Baku">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Edit Bahan Baku</h1>
            <p class="text-sm text-stone-500">Perbarui nama, satuan, atau penyesuaian stok bahan baku.</p>
        </div>
        <a href="{{ route('ingredients.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
            &larr; Kembali ke Bahan Baku
        </a>
    </x-slot>

    <div class="max-w-xl bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        <form method="POST" action="{{ route('ingredients.update', $ingredient) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-stone-700 mb-1">Nama Bahan Baku</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name', $ingredient->name) }}"
                    required
                    autofocus
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                @error('name')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="unit" class="block text-sm font-medium text-stone-700 mb-1">Satuan</label>
                <input
                    id="unit"
                    type="text"
                    name="unit"
                    list="unit-suggestions"
                    value="{{ old('unit', $ingredient->unit) }}"
                    required
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                <datalist id="unit-suggestions">
                    <option value="gram">
                    <option value="ml">
                    <option value="pcs">
                    <option value="kg">
                    <option value="liter">
                    <option value="pack">
                </datalist>
                @error('unit')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="current_stock" class="block text-sm font-medium text-stone-700 mb-1">Stok Saat Ini</label>
                <input
                    id="current_stock"
                    type="number"
                    name="current_stock"
                    value="{{ old('current_stock', (float) $ingredient->current_stock) }}"
                    min="0"
                    step="0.01"
                    required
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                @error('current_stock')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="min_stock" class="block text-sm font-medium text-stone-700 mb-1">Batas Minimum Stok</label>
                <input
                    id="min_stock"
                    type="number"
                    name="min_stock"
                    value="{{ old('min_stock', (float) $ingredient->min_stock) }}"
                    min="0"
                    step="0.01"
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                @error('min_stock')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-stone-100">
                <a href="{{ route('ingredients.index') }}" class="px-4 py-2 rounded-lg border border-stone-300 text-sm font-medium text-stone-700 hover:bg-stone-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>