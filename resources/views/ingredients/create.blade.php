<x-app-layout title="Tambah Bahan Baku">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Tambah Bahan Baku Baru</h1>
            <p class="text-sm text-stone-500">Contoh: Biji Kopi Arabika (gram), Susu UHT Full Cream (ml), Cup 16oz (pcs).</p>
        </div>
        <a href="{{ route('ingredients.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
            &larr; Kembali ke Bahan Baku
        </a>
    </x-slot>

    <div class="max-w-xl bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        <form method="POST" action="{{ route('ingredients.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-stone-700 mb-1">Nama Bahan Baku</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    placeholder="Contoh: Biji Kopi Arabika"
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
                    value="{{ old('unit') }}"
                    required
                    placeholder="gram / ml / pcs"
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                <datalist id="unit-suggestions">
                    <option value="gram">
                    <option value="ml">
                    <option value="pcs">
                    <option value="kg">
                    <option value="liter">
                    <option value="pack">
                </datalist>
                <p class="mt-1 text-xs text-stone-500">Pilih atau ketik satuan seperti <code>gram</code>, <code>ml</code>, atau <code>pcs</code>.</p>
                @error('unit')
                <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="current_stock" class="block text-sm font-medium text-stone-700 mb-1">Stok Awal (Opsional)</label>
                <input
                    id="current_stock"
                    type="number"
                    name="current_stock"
                    value="{{ old('current_stock', 0) }}"
                    min="0"
                    step="0.01"
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm">
                <p class="mt-1 text-xs text-stone-500">Default 0. Penambahan stok selanjutnya sebaiknya dicatat melalui menu Catatan Stok Masuk.</p>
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
                    value="{{ old('min_stock', 0) }}"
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
                    Simpan Bahan Baku
                </button>
            </div>
        </form>
    </div>
</x-app-layout>