<x-app-layout title="Tambah Kategori">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Tambah Kategori Baru</h1>
            <p class="text-sm text-stone-500">Contoh: Espresso Based, Non-Coffee, Manual Brew, Snack.</p>
        </div>
        <a href="{{ route('categories.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">
            &larr; Kembali ke Kategori
        </a>
    </x-slot>

    <div class="max-w-xl bg-white rounded-xl border border-stone-200 shadow-sm p-6">
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-stone-700 mb-1">Nama Kategori</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    placeholder="Contoh: Espresso Based"
                    class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                >
                @error('name')
                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('categories.index') }}" class="px-4 py-2 rounded-lg border border-stone-300 text-sm font-medium text-stone-700 hover:bg-stone-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold shadow-sm transition">
                    Simpan Kategori
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
