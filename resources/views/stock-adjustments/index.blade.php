<x-app-layout title="Penyesuaian Stok">
  <x-slot name="header">
    <div>
      <h1 class="text-xl font-bold text-stone-900">Penyesuaian Stok</h1>
      <p class="text-sm text-stone-500">Catat bahan yang terbuang, dipakai untuk penjualan, atau dipakai untuk internal.</p>
    </div>
    <a href="{{ route('ingredients.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Lihat bahan baku</a>
  </x-slot>

  <div class="space-y-6">
    <section class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
      <h2 class="mb-4 text-base font-bold text-stone-900">Catat Pengurangan Stok</h2>
      @if ($ingredients->isEmpty())
      <p class="rounded-md border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">Tambahkan bahan baku sebelum membuat penyesuaian.</p>
      @else
      <form method="POST" action="{{ route('stock-adjustments.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">
        @csrf
        <div class="lg:col-span-2">
          <label for="ingredient_id" class="mb-1 block text-sm font-medium text-stone-700">Bahan Baku</label>
          <select id="ingredient_id" name="ingredient_id" required class="w-full rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            <option value="">-- Pilih Bahan --</option>
            @foreach ($ingredients as $ingredient)
            <option value="{{ $ingredient->id }}" @selected(old('ingredient_id')==$ingredient->id)>
              {{ $ingredient->name }} ({{ rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',') }} {{ $ingredient->unit }})
            </option>
            @endforeach
          </select>
          @error('ingredient_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
          <label for="type" class="mb-1 block text-sm font-medium text-stone-700">Jenis</label>
          <select id="type" name="type" required class="w-full rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
            <option value="">-- Pilih Jenis --</option>
            <option value="waste" @selected(old('type')==='waste' )>Terbuang dan rusak</option>
            <option value="sales_use" @selected(old('type')==='sales_use' )>Dipakai untuk penjualan</option>
            <option value="internal_use" @selected(old('type')==='internal_use' )>Dipakai untuk internal</option>
          </select>
          @error('type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
          <label for="quantity" class="mb-1 block text-sm font-medium text-stone-700">Jumlah Dikurangi</label>
          <input id="quantity" type="number" name="quantity" value="{{ old('quantity') }}" min="0.01" step="0.01" required class="w-full rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
          @error('quantity')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
          <label for="adjusted_at" class="mb-1 block text-sm font-medium text-stone-700">Tanggal</label>
          <input id="adjusted_at" type="date" name="adjusted_at" value="{{ old('adjusted_at', today()->toDateString()) }}" required class="w-full rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
          @error('adjusted_at')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="md:col-span-2 lg:col-span-4">
          <label for="notes" class="mb-1 block text-sm font-medium text-stone-700">Catatan (Opsional)</label>
          <input id="notes" type="text" name="notes" value="{{ old('notes') }}" maxlength="1000" class="w-full rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500" placeholder="Alasan atau detail penyesuaian">
          @error('notes')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-end">
          <button type="submit" class="w-full rounded-md bg-amber-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-700">Simpan Penyesuaian</button>
        </div>
      </form>
      @endif
    </section>

    <section class="overflow-hidden rounded-lg border border-stone-200 bg-white shadow-sm">
      <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-200 px-5 py-4">
        <h2 class="font-bold text-stone-900">Riwayat Penyesuaian</h2>
        <span class="text-xs text-stone-500">Tanggal terbaru terlebih dahulu</span>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200">
          <thead class="bg-stone-50">
            <tr>
              <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-stone-500">Tanggal</th>
              <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-stone-500">Bahan Baku</th>
              <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-stone-500">Jenis</th>
              <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-stone-500">Jumlah</th>
              <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-stone-500">Catatan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-stone-200">
            @forelse ($stockAdjustments as $adjustment)
            <tr>
              <td class="whitespace-nowrap px-5 py-3.5 text-sm text-stone-700">{{ $adjustment->adjusted_at->format('d M Y') }}</td>
              <td class="px-5 py-3.5 text-sm font-semibold text-stone-900">{{ $adjustment->ingredient?->name ?? '-' }}</td>
              <td class="px-5 py-3.5 text-sm text-stone-700">{{ ['waste' => 'Terbuang dan rusak', 'sales_use' => 'Dipakai untuk penjualan', 'internal_use' => 'Dipakai untuk internal', 'opname' => 'Stok fisik kurang'][$adjustment->type] }}</td>
              <td class="whitespace-nowrap px-5 py-3.5 text-right text-sm font-semibold text-red-700">-{{ rtrim(rtrim(number_format((float) $adjustment->quantity, 2, ',', '.'), '0'), ',') }} {{ $adjustment->ingredient?->unit }}</td>
              <td class="px-5 py-3.5 text-sm text-stone-600">{{ $adjustment->notes ?: '—' }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="px-5 py-10 text-center text-sm text-stone-500">Belum ada penyesuaian stok.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($stockAdjustments->hasPages())
      <div class="border-t border-stone-200 px-5 py-3">{{ $stockAdjustments->links() }}</div>
      @endif
    </section>
  </div>
</x-app-layout>