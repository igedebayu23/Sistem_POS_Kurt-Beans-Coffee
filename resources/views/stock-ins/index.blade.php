<x-app-layout title="Catatan Stok Masuk">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Catatan Stok Masuk (Restock Log)</h1>
            <p class="text-sm text-stone-500">Catat belanja bahan baku — stok penyimpanan akan bertambah otomatis.</p>
        </div>
        <a
            href="{{ route('ingredients.index') }}"
            class="inline-flex items-center px-3.5 py-2 border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-sm font-medium rounded-lg transition"
        >
            Lihat Master Bahan Baku
        </a>
    </x-slot>

    <div class="space-y-6">
        {{-- Form Input Stok Masuk --}}
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm p-6">
            <h2 class="text-base font-bold text-stone-900 mb-4">Input Belanja / Stok Masuk</h2>

            @if ($ingredients->isEmpty())
                <div class="rounded-lg bg-amber-50 border border-amber-200 p-4 text-sm text-amber-800">
                    Belum ada master bahan baku.
                    <a href="{{ route('ingredients.create') }}" class="font-semibold underline">Tambah bahan baku terlebih dahulu</a> sebelum mencatat stok masuk.
                </div>
            @else
                <form method="POST" action="{{ route('stock-ins.store') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    @csrf

                    <div class="lg:col-span-2">
                        <label for="ingredient_id" class="block text-sm font-medium text-stone-700 mb-1">Bahan Baku</label>
                        <select
                            id="ingredient_id"
                            name="ingredient_id"
                            required
                            class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                        >
                            <option value="">-- Pilih Bahan Baku --</option>
                            @foreach ($ingredients as $ingredient)
                                @php
                                    $stockLabel = rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',');
                                @endphp
                                <option
                                    value="{{ $ingredient->id }}"
                                    @selected(old('ingredient_id', $selectedIngredientId) == $ingredient->id)
                                >
                                    {{ $ingredient->name }} (Stok: {{ $stockLabel }} {{ $ingredient->unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('ingredient_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="quantity" class="block text-sm font-medium text-stone-700 mb-1">Jumlah Dibeli</label>
                        <input
                            id="quantity"
                            type="number"
                            name="quantity"
                            value="{{ old('quantity') }}"
                            min="0.01"
                            step="0.01"
                            required
                            placeholder="Contoh: 1000"
                            class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                        >
                        @error('quantity')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="purchase_cost" class="block text-sm font-medium text-stone-700 mb-1">Biaya Belanja (Rp)</label>
                        <input
                            id="purchase_cost"
                            type="number"
                            name="purchase_cost"
                            value="{{ old('purchase_cost') }}"
                            min="0"
                            step="100"
                            required
                            placeholder="Contoh: 150000"
                            class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                        >
                        @error('purchase_cost')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="purchase_date" class="block text-sm font-medium text-stone-700 mb-1">Tanggal Belanja</label>
                        <input
                            id="purchase_date"
                            type="date"
                            name="purchase_date"
                            value="{{ old('purchase_date', now()->toDateString()) }}"
                            required
                            class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                        >
                        @error('purchase_date')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2 lg:col-span-2">
                        <label for="notes" class="block text-sm font-medium text-stone-700 mb-1">Catatan / Supplier (Opsional)</label>
                        <input
                            id="notes"
                            type="text"
                            name="notes"
                            value="{{ old('notes') }}"
                            placeholder="Contoh: Beli di Roastery Lokal / Toko Grosir"
                            class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500 text-sm"
                        >
                        @error('notes')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-end">
                        <button
                            type="submit"
                            class="w-full py-2.5 px-4 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
                        >
                            Simpan Stok Masuk
                        </button>
                    </div>
                </form>
            @endif
        </div>

        {{-- Tabel Riwayat Belanja Bahan Baku --}}
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-stone-900">Riwayat Belanja Bahan Baku</h2>
                <span class="text-xs text-stone-500">Diurutkan dari tanggal terbaru</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-stone-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-stone-500 uppercase tracking-wider">Bahan Baku</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-stone-500 uppercase tracking-wider">Jumlah Masuk</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-stone-500 uppercase tracking-wider">Biaya Belanja</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-stone-500 uppercase tracking-wider">Catatan / Supplier</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 bg-white">
                        @forelse ($stockIns as $stockIn)
                            @php
                                $qtyDisplay = rtrim(rtrim(number_format((float) $stockIn->quantity, 2, ',', '.'), '0'), ',');
                            @endphp
                            <tr class="hover:bg-stone-50/70 transition">
                                <td class="px-5 py-3.5 text-sm text-stone-700 whitespace-nowrap">
                                    {{ $stockIn->purchase_date->format('d M Y') }}
                                </td>
                                <td class="px-5 py-3.5 text-sm font-semibold text-stone-900">
                                    {{ $stockIn->ingredient?->name ?? '-' }}
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
                                        +{{ $qtyDisplay }} {{ $stockIn->ingredient?->unit }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right text-sm font-semibold text-stone-900 whitespace-nowrap">
                                    Rp {{ number_format((float) $stockIn->purchase_cost, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-sm text-stone-600">
                                    {{ $stockIn->notes ?: '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-stone-500">
                                    Belum ada riwayat belanja bahan baku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($stockIns->hasPages())
                <div class="px-5 py-3 border-t border-stone-200 bg-stone-50/50">
                    {{ $stockIns->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
