<x-app-layout title="Daftar Menu">
    <x-slot name="header">
        <div>
            <h1 class="text-xl font-bold text-stone-900">Daftar Menu</h1>
            <p class="text-sm text-stone-500">Kelola katalog menu kopi dan ubah status ketersediaan secara instan.</p>
        </div>
        <div class="flex items-center gap-2">
            <a
                href="{{ route('categories.index') }}"
                class="inline-flex items-center px-3.5 py-2 border border-stone-300 bg-white hover:bg-stone-50 text-stone-700 text-sm font-medium rounded-lg transition"
            >
                Kelola Kategori
            </a>
            <a
                href="{{ route('products.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Menu</span>
            </a>
        </div>
    </x-slot>

    <div
        x-data="{
            toast: null,
            toastType: 'success',
            showToast(msg, type = 'success') {
                this.toast = msg;
                this.toastType = type;
                clearTimeout(this._t);
                this._t = setTimeout(() => { this.toast = null; }, 2800);
            }
        }"
    >
        {{-- Toast Feedback for Quick Toggle --}}
        <div
            x-show="toast"
            x-cloak
            x-transition
            :class="toastType === 'success' ? 'bg-stone-900 text-white' : 'bg-red-600 text-white'"
            class="fixed bottom-5 right-5 z-50 px-4 py-2.5 rounded-lg shadow-lg text-sm font-medium"
            x-text="toast"
        ></div>

        {{-- Filter & Search Bar --}}
        <form method="GET" action="{{ route('products.index') }}" class="mb-4 bg-white rounded-xl border border-stone-200 p-4 flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama menu..."
                    class="w-full rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500"
                >
            </div>
            <div class="sm:w-56">
                <select name="category_id" class="w-full rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-4 py-2 bg-stone-800 hover:bg-stone-900 text-white text-sm font-medium rounded-lg transition">
                    Filter
                </button>
                @if (request()->filled('search') || request()->filled('category_id'))
                    <a href="{{ route('products.index') }}" class="px-3 py-2 text-sm text-stone-600 hover:text-stone-900">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Products Table --}}
        <div class="bg-white rounded-xl border border-stone-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wider">Menu</th>
                            <th class="px-5 py-3.5 text-left text-xs font-semibold text-stone-500 uppercase tracking-wider">Kategori</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold text-stone-500 uppercase tracking-wider">Harga</th>
                            <th class="px-5 py-3.5 text-center text-xs font-semibold text-stone-500 uppercase tracking-wider">Ketersediaan</th>
                            <th class="px-5 py-3.5 text-right text-xs font-semibold text-stone-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 bg-white">
                        @forelse ($products as $product)
                            <tr
                                class="hover:bg-stone-50/70 transition"
                                x-data="{
                                    available: @js((bool) $product->is_available),
                                    loading: false,
                                    async toggle() {
                                        if (this.loading) return;
                                        this.loading = true;
                                        const previous = this.available;
                                        this.available = !previous;
                                        try {
                                            const res = await fetch('{{ route('products.toggle-availability', $product) }}', {
                                                method: 'PATCH',
                                                headers: {
                                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                                    'Accept': 'application/json',
                                                },
                                            });
                                            if (!res.ok) throw new Error('Gagal memperbarui status.');
                                            const data = await res.json();
                                            this.available = data.is_available;
                                            showToast(data.message, 'success');
                                        } catch (err) {
                                            this.available = previous;
                                            showToast('Gagal mengubah status menu.', 'error');
                                        } finally {
                                            this.loading = false;
                                        }
                                    }
                                }"
                            >
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        @if ($product->image)
                                            <img
                                                src="{{ $product->image_url }}"
                                                alt="{{ $product->name }}"
                                                class="w-11 h-11 rounded-lg object-cover border border-stone-200 shrink-0"
                                            >
                                        @else
                                            <div class="w-11 h-11 rounded-lg bg-amber-50 border border-amber-200/70 flex items-center justify-center text-amber-600 shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z" />
                                                </svg>
                                            </div>
                                        @endif
                                        <span class="font-semibold text-stone-900 text-sm">{{ $product->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-sm text-stone-600">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-100 text-stone-700">
                                        {{ $product->category?->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right font-semibold text-stone-900 text-sm whitespace-nowrap">
                                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-center gap-2.5">
                                        <button
                                            type="button"
                                            role="switch"
                                            :aria-checked="available.toString()"
                                            :disabled="loading"
                                            @click="toggle()"
                                            :class="available ? 'bg-emerald-500' : 'bg-stone-300'"
                                            class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-1 disabled:opacity-60"
                                        >
                                            <span
                                                :class="available ? 'translate-x-5' : 'translate-x-0'"
                                                class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200"
                                            ></span>
                                        </button>
                                        <span
                                            :class="available ? 'text-emerald-700 bg-emerald-50' : 'text-stone-600 bg-stone-100'"
                                            class="inline-flex items-center px-2 py-0.5 rounded text-xs font-semibold w-16 justify-center"
                                            x-text="available ? 'Tersedia' : 'Habis'"
                                        ></span>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-right text-sm space-x-2 whitespace-nowrap">
                                    <a
                                        href="{{ route('products.edit', $product) }}"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-100 font-medium text-xs transition"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('products.destroy', $product) }}"
                                        class="inline-block"
                                        onsubmit="return confirm('Hapus menu {{ addslashes($product->name) }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 font-medium text-xs transition"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-sm text-stone-500">
                                    Belum ada menu ditemukan.
                                    @if ($categories->isEmpty())
                                        Silakan buat <a href="{{ route('categories.create') }}" class="text-amber-600 font-semibold underline">Kategori Menu</a> terlebih dahulu.
                                    @else
                                        Klik <strong>Tambah Menu</strong> untuk menambahkan produk.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
