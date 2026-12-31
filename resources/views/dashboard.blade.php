<x-app-layout title="Dashboard">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Ringkasan Operasional</h1>
            <p class="text-sm text-stone-500">{{ $today->translatedFormat('l, d F Y') }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if ($lowStockIngredients->isNotEmpty())
        <section class="rounded-lg border border-red-200 bg-red-50 px-5 py-4" role="alert">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-bold text-red-900">Peringatan stok bahan baku</h2>
                    <p class="mt-1 text-sm text-red-800">{{ $lowStockIngredients->count() }} bahan baku menipis atau habis.</p>
                </div>
                <a href="{{ route('ingredients.index') }}" class="text-sm font-semibold text-red-900 underline">Lihat bahan baku</a>
            </div>
            <ul class="mt-3 grid gap-x-6 gap-y-1 text-sm text-red-900 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($lowStockIngredients as $ingredient)
                <li>{{ $ingredient->name }}: {{ rtrim(rtrim(number_format((float) $ingredient->current_stock, 2, ',', '.'), '0'), ',') }} {{ $ingredient->unit }} ({{ (float) $ingredient->current_stock <= 0 ? 'Habis' : 'Menipis' }})</li>
                @endforeach
            </ul>
        </section>
        @endif

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">Total Omzet Hari Ini</p>
                <p class="mt-2 text-2xl font-bold text-stone-900">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</p>
                <dl class="mt-3 space-y-1 border-t border-stone-100 pt-3 text-xs text-stone-600">
                    <div class="flex justify-between">
                        <dt>Tunai</dt>
                        <dd>Rp {{ number_format($cashRevenue, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>QRIS</dt>
                        <dd>Rp {{ number_format($qrisRevenue, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">Transaksi &amp; Item Terjual</p>
                <p class="mt-2 text-2xl font-bold text-stone-900">{{ number_format($transactionCount, 0, ',', '.') }} <span class="text-sm font-medium text-stone-500">nota</span></p>
                <p class="mt-3 border-t border-stone-100 pt-3 text-xs text-stone-600">{{ number_format($itemsSold, 0, ',', '.') }} item terjual</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">Belanja Bahan Baku Hari Ini</p>
                <p class="mt-2 text-2xl font-bold text-stone-900">Rp {{ number_format($stockPurchaseTotal, 0, ',', '.') }}</p>
                <p class="mt-3 border-t border-stone-100 pt-3 text-xs text-stone-600">Total catatan stok masuk hari ini</p>
            </article>
            <article class="rounded-lg border border-stone-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-stone-500">Arus Kas Bersih Harian</p>
                <p class="mt-2 text-2xl font-bold {{ $netCashflow < 0 ? 'text-red-700' : 'text-emerald-700' }}">Rp {{ number_format($netCashflow, 0, ',', '.') }}</p>
                <p class="mt-3 border-t border-stone-100 pt-3 text-xs text-stone-600">Omzet dikurangi belanja</p>
            </article>
        </section>

        <section class="flex flex-wrap items-center justify-between gap-3 border-t border-stone-200 pt-5">
            <div>
                <h2 class="font-bold text-stone-900">Operasional</h2>
                <p class="text-sm text-stone-500">Akses cepat ke transaksi dan pencatatan stok.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('orders.index') }}" class="rounded-md border border-stone-300 bg-white px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Riwayat transaksi</a>
                <a href="{{ route('stock-adjustments.index') }}" class="rounded-md bg-amber-600 px-3 py-2 text-sm font-semibold text-white hover:bg-amber-700">Penyesuaian stok</a>
            </div>
        </section>
    </div>
</x-app-layout>