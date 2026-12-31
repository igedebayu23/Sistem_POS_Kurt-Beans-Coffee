<x-app-layout title="Master Bahan Baku">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Master Bahan Baku</h1>
            <p class="text-sm text-stone-500">Daftar bahan baku penyimpanan beserta satuan dan stok tersisa saat ini.</p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('stock-ins.index') }}"
                class="inline-flex items-center px-3.5 py-2 border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-sm font-medium rounded-lg transition">
                Catat Stok Masuk
            </a>
            <a
                href="{{ route('ingredients.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-lg shadow-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Bahan Baku</span>
            </a>
        </div>
    </x-slot>

    @if ($lowStockIngredients->isNotEmpty())
    <section class="mb-5 rounded-lg border border-amber-300 bg-amber-50 px-5 py-4" role="alert">
        <h2 class="font-bold text-amber-900">Peringatan stok bahan baku</h2>
        <ul class="mt-2 grid gap-x-6 gap-y-1 text-sm text-amber-900 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($lowStockIngredients as $ingredient)
            <li>{{ $ingredient->name }}: {{ rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',') }} {{ $ingredient->unit }} (minimum {{ rtrim(rtrim(number_format((float) $ingredient->min_stock, 2, ',', '.'), '0'), ',') }}; {{ (float) $ingredient->current_stock <= 0 ? 'Habis' : 'Menipis' }})</li>
            @endforeach
        </ul>
    </section>
    @endif

    <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200">
                <thead class="bg-stone-50">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wider">Nama Bahan Baku</th>
                        <th class="px-5 py-3.5 text-center text-xs font-semibold text-stone-500 uppercase tracking-wider">Satuan</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-stone-500 uppercase tracking-wider">Stok Saat Ini</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-stone-500 uppercase tracking-wider">Stok Minimum</th>
                        <th class="px-5 py-3.5 text-center text-xs font-semibold text-stone-500 uppercase tracking-wider">Status</th>
                        <th class="px-5 py-3.5 text-center text-xs font-semibold text-stone-500 uppercase tracking-wider">Riwayat Restock</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 bg-white">
                    @forelse ($ingredients as $ingredient)
                    @php
                    $stockDisplay = rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',');
                    @endphp
                    <tr class="hover:bg-stone-50/70 transition">
                        <td class="px-5 py-3.5 font-semibold text-stone-900 text-sm">{{ $ingredient->name }}</td>
                        <td class="px-5 py-3.5 text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-100 text-stone-700">
                                {{ $ingredient->unit }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <span class="text-sm font-bold {{ (float) $ingredient->current_stock > 0 ? 'text-emerald-700' : 'text-stone-500' }}">
                                {{ $stockDisplay }} {{ $ingredient->unit }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right text-sm text-stone-700 whitespace-nowrap">
                            {{ rtrim(rtrim(number_format((float) $ingredient->min_stock, 2, ',', '.'), '0'), ',') }} {{ $ingredient->unit }}
                        </td>
                        <td class="px-5 py-3.5 text-center">
                            @if ((float) $ingredient->current_stock <= 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">Habis</span>
                                @elseif ((float) $ingredient->current_stock <= (float) $ingredient->min_stock)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menipis</span>
                                    @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Aman</span>
                                    @endif
                        </td>
                        <td class="px-5 py-3.5 text-center text-xs text-stone-500">
                            {{ $ingredient->stock_ins_count }}x belanja
                        </td>
                        <td class="px-5 py-3.5 text-right text-sm space-x-2 whitespace-nowrap">
                            <a
                                href="{{ route('stock-ins.index', ['ingredient_id' => $ingredient->id]) }}"
                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 hover:bg-emerald-100 font-medium text-xs transition">
                                + Restock
                            </a>
                            <a
                                href="{{ route('ingredients.edit', $ingredient) }}"
                                class="inline-flex items-center px-3 py-1.5 rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-100 font-medium text-xs transition">
                                Edit
                            </a>
                            <form
                                method="POST"
                                action="{{ route('ingredients.destroy', $ingredient) }}"
                                class="inline-block"
                                onsubmit="return confirm('Hapus bahan baku {{ addslashes($ingredient->name) }} beserta riwayat stok masuknya?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium text-xs transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-stone-500">
                            Belum ada bahan baku. Klik <strong>Tambah Bahan Baku</strong> untuk mencatat item penyimpanan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>