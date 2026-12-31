<x-app-layout title="Riwayat Transaksi">
  <x-slot name="header">
    <div>
      <h1 class="text-xl font-bold text-stone-900">Riwayat Transaksi</h1>
      <p class="text-sm text-stone-500">Pilih invoice untuk melihat detail dan mencetak ulang struk.</p>
    </div>
    <a href="{{ route('pos.index') }}" class="text-sm font-medium text-stone-600 hover:text-stone-900">Kembali ke POS</a>
  </x-slot>

  <section class="overflow-hidden rounded-lg border border-stone-200 bg-white shadow-sm">
    <form method="GET" action="{{ route('orders.index') }}" class="flex flex-wrap items-end gap-3 border-b border-stone-200 bg-stone-50/70 px-5 py-4">
      <div>
        <label for="date" class="mb-1 block text-sm font-medium text-stone-700">Tanggal Transaksi</label>
        <input id="date" type="date" name="date" value="{{ $selectedDate }}" class="rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
      </div>
      <button type="submit" class="rounded-md bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">Tampilkan</button>
    </form>
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-stone-200">
        <thead class="bg-white">
          <tr>
            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-stone-500">Invoice</th>
            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-stone-500">Waktu</th>
            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-stone-500">Pelanggan</th>
            <th class="px-5 py-3 text-center text-xs font-semibold uppercase text-stone-500">Pembayaran</th>
            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-stone-500">Item</th>
            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-stone-500">Total</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
          @forelse ($orders as $order)
          <tr class="hover:bg-stone-50">
            <td class="px-5 py-3.5 text-sm font-semibold"><a class="text-amber-800 underline decoration-amber-300 underline-offset-2" href="{{ route('orders.show', $order) }}">{{ $order->invoice_number }}</a></td>
            <td class="whitespace-nowrap px-5 py-3.5 text-sm text-stone-600">{{ $order->created_at->format('H:i') }}</td>
            <td class="px-5 py-3.5 text-sm text-stone-700">{{ $order->customer_name ?: 'Pelanggan umum' }}</td>
            <td class="px-5 py-3.5 text-center text-sm text-stone-700">{{ $order->payment_method === 'cash' ? 'Tunai' : 'QRIS' }}</td>
            <td class="px-5 py-3.5 text-right text-sm text-stone-700">{{ $order->items_sum_quantity ?? 0 }}</td>
            <td class="whitespace-nowrap px-5 py-3.5 text-right text-sm font-semibold text-stone-900">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="px-5 py-10 text-center text-sm text-stone-500">Tidak ada transaksi pada tanggal ini.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if ($orders->hasPages())
    <div class="border-t border-stone-200 px-5 py-3">{{ $orders->links() }}</div>
    @endif
  </section>
</x-app-layout>