<x-app-layout title="Struk {{ $order->invoice_number }}">
  <x-slot name="header">
    <div>
      <h1 class="text-xl font-bold text-stone-900">Detail Transaksi</h1>
      <p class="text-sm text-stone-500">{{ $order->invoice_number }}</p>
    </div>
    <div class="flex gap-2">
      <a href="{{ route('orders.index', ['date' => $order->created_at->toDateString()]) }}" class="rounded-md border border-stone-300 px-3 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Kembali</a>
      <button type="button" onclick="window.print()" class="no-print inline-flex items-center gap-2 rounded-md bg-amber-600 px-3 py-2 text-sm font-semibold text-white hover:bg-amber-700" aria-label="Cetak ulang struk">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6z" />
        </svg>
        <span>Cetak Ulang Struk</span>
      </button>
    </div>
  </x-slot>

  <article class="mx-auto max-w-2xl rounded-lg border border-stone-200 bg-white p-6 shadow-sm print:max-w-none print:border-0 print:p-0 print:shadow-none">
    <div class="border-b border-dashed border-stone-300 pb-5 text-center">
      <h2 class="text-lg font-bold text-stone-900">Kurt Beans Coffee</h2>
      <p class="mt-1 text-sm text-stone-600">Struk Pembayaran</p>
    </div>
    <dl class="grid grid-cols-2 gap-x-6 gap-y-2 border-b border-dashed border-stone-300 py-4 text-sm">
      <dt class="text-stone-500">Invoice</dt>
      <dd class="text-right font-semibold text-stone-900">{{ $order->invoice_number }}</dd>
      <dt class="text-stone-500">Tanggal</dt>
      <dd class="text-right text-stone-900">{{ $order->created_at->format('d M Y, H:i') }}</dd>
      <dt class="text-stone-500">Pelanggan</dt>
      <dd class="text-right text-stone-900">{{ $order->customer_name ?: 'Pelanggan umum' }}</dd>
      <dt class="text-stone-500">Kasir</dt>
      <dd class="text-right text-stone-900">{{ $order->user?->name ?? 'Owner' }}</dd>
      <dt class="text-stone-500">Pembayaran</dt>
      <dd class="text-right text-stone-900">{{ $order->payment_method === 'cash' ? 'Tunai' : 'QRIS' }}</dd>
    </dl>
    <div class="divide-y divide-stone-100">
      @foreach ($order->items as $item)
      <div class="flex items-start justify-between gap-4 py-3 text-sm">
        <div>
          <p class="font-semibold text-stone-900">{{ $item->product?->name ?? 'Menu' }}</p>
          <p class="text-stone-500">{{ $item->quantity }} × Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}@if ($item->notes) · {{ $item->notes }}@endif</p>
        </div>
        <p class="whitespace-nowrap font-medium text-stone-900">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</p>
      </div>
      @endforeach
    </div>
    <dl class="space-y-2 border-t border-dashed border-stone-300 pt-4 text-sm">
      <div class="flex justify-between font-bold text-stone-900">
        <dt>Total</dt>
        <dd>Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd>
      </div>
      @if ($order->payment_method === 'cash')
      <div class="flex justify-between text-stone-600">
        <dt>Tunai diterima</dt>
        <dd>Rp {{ number_format((float) $order->cash_received, 0, ',', '.') }}</dd>
      </div>
      <div class="flex justify-between text-stone-600">
        <dt>Kembalian</dt>
        <dd>Rp {{ number_format((float) $order->change_amount, 0, ',', '.') }}</dd>
      </div>
      @endif
    </dl>
  </article>
</x-app-layout>