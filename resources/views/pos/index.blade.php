<x-app-layout title="Kasir POS" :fullBleed="true">
    <div
        x-data="posApp({
            products: @js($products),
            categories: @js($categories),
            checkoutUrl: '{{ route('pos.orders.store') }}'
        })"
        class="min-h-screen lg:h-screen flex flex-col lg:flex-row overflow-hidden bg-stone-100"
    >
        {{-- PANEL KIRI: Katalog Cepat --}}
        <section class="flex-1 flex flex-col min-w-0 lg:h-screen overflow-hidden no-print">
            {{-- Top Search & Category Filter Header --}}
            <div class="bg-white border-b border-stone-200 px-5 py-4 space-y-3 shrink-0">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h1 class="text-lg font-bold text-stone-900">Kasir POS</h1>
                        <p class="text-xs text-stone-500">Klik menu untuk menambahkan ke keranjang pesanan.</p>
                    </div>
                    <div class="relative w-full sm:w-72">
                        <svg class="w-4 h-4 text-stone-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input
                            type="text"
                            x-model="search"
                            placeholder="Cari menu kopi..."
                            class="w-full pl-9 pr-8 py-2 rounded-lg border-stone-300 text-sm focus:border-amber-500 focus:ring-amber-500"
                        >
                        <button
                            x-show="search.length > 0"
                            x-cloak
                            type="button"
                            @click="search = ''"
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600 text-xs font-bold"
                        >
                            &times;
                        </button>
                    </div>
                </div>

                {{-- Category Pills --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-1">
                    <button
                        type="button"
                        @click="selectedCategory = null"
                        :class="selectedCategory === null ? 'bg-stone-900 text-white shadow-sm' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'"
                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition"
                    >
                        Semua (<span x-text="products.length"></span>)
                    </button>
                    <template x-for="cat in categories" :key="cat.id">
                        <button
                            type="button"
                            @click="selectedCategory = cat.id"
                            :class="selectedCategory === cat.id ? 'bg-amber-600 text-white shadow-sm' : 'bg-stone-100 text-stone-700 hover:bg-stone-200'"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition"
                            x-text="cat.name"
                        ></button>
                    </template>
                </div>
            </div>

            {{-- Product Grid --}}
            <div class="flex-1 overflow-y-auto p-5">
                <template x-if="filteredProducts.length === 0">
                    <div class="h-64 flex flex-col items-center justify-center text-center bg-white rounded-xl border border-dashed border-stone-300 p-6">
                        <svg class="w-10 h-10 text-stone-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z" />
                        </svg>
                        <p class="text-sm font-medium text-stone-700">Tidak ada menu tersedia untuk filter ini.</p>
                        <p class="text-xs text-stone-500 mt-1">
                            Pastikan produk sudah ditambahkan dan berstatus <strong>Tersedia</strong> di
                            <a href="{{ route('products.index') }}" class="text-amber-600 font-semibold underline">Daftar Menu</a>.
                        </p>
                    </div>
                </template>

                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3.5">
                    <template x-for="product in filteredProducts" :key="product.id">
                        <button
                            type="button"
                            @click="addToCart(product)"
                            class="group relative bg-white rounded-xl border border-stone-200 hover:border-amber-500 hover:shadow-md transition text-left overflow-hidden flex flex-col focus:outline-none focus:ring-2 focus:ring-amber-500"
                        >
                            {{-- Cart Qty Badge --}}
                            <template x-if="getCartQty(product.id) > 0">
                                <span
                                    class="absolute top-2 right-2 z-10 min-w-[24px] h-6 px-1.5 rounded-full bg-amber-600 text-white text-xs font-bold flex items-center justify-center shadow"
                                    x-text="getCartQty(product.id)"
                                ></span>
                            </template>

                            {{-- Image or Placeholder --}}
                            <div class="aspect-[4/3] w-full bg-stone-100 overflow-hidden">
                                <template x-if="product.image_url">
                                    <img
                                        :src="product.image_url"
                                        :alt="product.name"
                                        class="w-full h-full object-cover group-hover:scale-105 transition duration-200"
                                    >
                                </template>
                                <template x-if="!product.image_url">
                                    <div class="w-full h-full bg-gradient-to-br from-amber-50 to-stone-100 flex items-center justify-center text-amber-500/70">
                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                                        </svg>
                                    </div>
                                </template>
                            </div>

                            {{-- Product Info --}}
                            <div class="p-3 flex-1 flex flex-col justify-between w-full">
                                <div>
                                    <div class="text-[11px] font-medium text-stone-400 truncate" x-text="product.category_name"></div>
                                    <div class="text-sm font-bold text-stone-900 line-clamp-2 mt-0.5" x-text="product.name"></div>
                                </div>
                                <div class="mt-2 text-sm font-extrabold text-amber-700" x-text="formatRupiah(product.price)"></div>
                            </div>
                        </button>
                    </template>
                </div>
            </div>
        </section>

        {{-- PANEL KANAN: Keranjang & Checkout --}}
        <aside class="w-full lg:w-[400px] xl:w-[430px] bg-white border-t lg:border-t-0 lg:border-l border-stone-200 flex flex-col lg:h-screen shrink-0 no-print">
            {{-- Cart Header --}}
            <div class="px-5 py-3.5 border-b border-stone-200 flex items-center justify-between shrink-0">
                <div>
                    <h2 class="text-base font-bold text-stone-900">Keranjang Pesanan</h2>
                    <p class="text-xs text-stone-500">
                        <span x-text="totalItems"></span> item dipilih
                    </p>
                </div>
                <button
                    type="button"
                    x-show="cart.length > 0"
                    x-cloak
                    @click="clearCart()"
                    class="text-xs font-medium text-red-600 hover:text-red-700 hover:underline"
                >
                    Kosongkan
                </button>
            </div>

            {{-- Cart Items List --}}
            <div class="flex-1 overflow-y-auto px-5 py-3 space-y-3 min-h-[180px]">
                <template x-if="cart.length === 0">
                    <div class="h-full min-h-[160px] flex flex-col items-center justify-center text-center text-stone-400 py-8">
                        <svg class="w-10 h-10 mb-2 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="text-sm font-medium text-stone-500">Keranjang masih kosong</p>
                        <p class="text-xs text-stone-400 mt-0.5">Pilih menu dari katalog di sebelah kiri.</p>
                    </div>
                </template>

                <template x-for="(item, idx) in cart" :key="item.product_id">
                    <div class="rounded-xl border border-stone-200 bg-stone-50/70 p-3 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-stone-900 truncate" x-text="item.name"></div>
                                <div class="text-xs text-stone-500" x-text="formatRupiah(item.price) + ' / pcs'"></div>
                            </div>
                            <button
                                type="button"
                                @click="removeItem(idx)"
                                class="text-stone-400 hover:text-red-600 p-1 rounded transition shrink-0"
                                title="Hapus item"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>

                        <div class="flex items-center justify-between gap-2">
                            <div class="inline-flex items-center rounded-lg border border-stone-300 bg-white overflow-hidden">
                                <button
                                    type="button"
                                    @click="decrementQty(idx)"
                                    class="w-7 h-7 flex items-center justify-center text-stone-700 hover:bg-stone-100 font-bold text-sm"
                                >
                                    &minus;
                                </button>
                                <span class="w-8 text-center text-xs font-bold text-stone-900" x-text="item.quantity"></span>
                                <button
                                    type="button"
                                    @click="incrementQty(idx)"
                                    class="w-7 h-7 flex items-center justify-center text-stone-700 hover:bg-stone-100 font-bold text-sm"
                                >
                                    +
                                </button>
                            </div>
                            <div class="text-sm font-bold text-stone-900" x-text="formatRupiah(item.price * item.quantity)"></div>
                        </div>

                        <div>
                            <input
                                type="text"
                                x-model="item.notes"
                                placeholder="Catatan item (mis. less ice, less sugar, extra shot)"
                                class="w-full px-2.5 py-1.5 text-xs rounded-lg border-stone-200 bg-white focus:border-amber-500 focus:ring-amber-500"
                            >
                        </div>
                    </div>
                </template>
            </div>

            {{-- Checkout Panel --}}
            <div class="border-t border-stone-200 bg-stone-50 px-5 py-4 space-y-3.5 shrink-0">
                {{-- Error Banner --}}
                <div
                    x-show="errorMessage"
                    x-cloak
                    class="rounded-lg bg-red-50 border border-red-200 px-3 py-2 text-xs text-red-700 font-medium"
                    x-text="errorMessage"
                ></div>

                {{-- Customer Name --}}
                <div>
                    <label for="customer_name" class="block text-xs font-semibold text-stone-600 mb-1">
                        Nama Pelanggan (Opsional)
                    </label>
                    <input
                        id="customer_name"
                        type="text"
                        x-model="customerName"
                        placeholder="Untuk panggilan pesanan..."
                        class="w-full px-3 py-2 text-sm rounded-lg border-stone-300 bg-white focus:border-amber-500 focus:ring-amber-500"
                    >
                </div>

                {{-- Payment Method Toggle --}}
                <div>
                    <span class="block text-xs font-semibold text-stone-600 mb-1.5">Metode Pembayaran</span>
                    <div class="grid grid-cols-2 gap-2">
                        <button
                            type="button"
                            @click="selectPaymentMethod('cash')"
                            :class="paymentMethod === 'cash' ? 'bg-stone-900 text-white border-stone-900 shadow-sm' : 'bg-white text-stone-700 border-stone-300 hover:bg-stone-100'"
                            class="py-2 px-3 rounded-lg border text-sm font-semibold transition"
                        >
                            Tunai (Cash)
                        </button>
                        <button
                            type="button"
                            @click="selectPaymentMethod('qris')"
                            :class="paymentMethod === 'qris' ? 'bg-amber-600 text-white border-amber-600 shadow-sm' : 'bg-white text-stone-700 border-stone-300 hover:bg-stone-100'"
                            class="py-2 px-3 rounded-lg border text-sm font-semibold transition"
                        >
                            QRIS (Konfirmasi)
                        </button>
                    </div>
                </div>

                {{-- Cash Input & Quick Denominations --}}
                <div x-show="paymentMethod === 'cash'" class="space-y-2">
                    <div>
                        <label for="cash_received" class="block text-xs font-semibold text-stone-600 mb-1">
                            Uang Diterima (Rp)
                        </label>
                        <input
                            id="cash_received"
                            type="number"
                            min="0"
                            step="500"
                            x-model.number="cashReceived"
                            placeholder="0"
                            class="w-full px-3 py-2 text-sm font-bold rounded-lg border-stone-300 bg-white focus:border-amber-500 focus:ring-amber-500"
                        >
                    </div>

                    {{-- Quick Cash Buttons --}}
                    <div class="grid grid-cols-4 gap-1.5">
                        <button
                            type="button"
                            @click="cashReceived = totalAmount"
                            :disabled="totalAmount <= 0"
                            class="py-1.5 px-2 rounded-md border border-amber-300 bg-amber-50 hover:bg-amber-100 text-amber-800 text-[11px] font-bold transition disabled:opacity-40"
                        >
                            Uang Pas
                        </button>
                        <button
                            type="button"
                            @click="cashReceived = 20000"
                            class="py-1.5 px-2 rounded-md border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 text-[11px] font-semibold transition"
                        >
                            20.000
                        </button>
                        <button
                            type="button"
                            @click="cashReceived = 50000"
                            class="py-1.5 px-2 rounded-md border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 text-[11px] font-semibold transition"
                        >
                            50.000
                        </button>
                        <button
                            type="button"
                            @click="cashReceived = 100000"
                            class="py-1.5 px-2 rounded-md border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 text-[11px] font-semibold transition"
                        >
                            100.000
                        </button>
                    </div>
                </div>

                {{-- Totals Summary --}}
                <div class="rounded-xl bg-white border border-stone-200 p-3 space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-semibold text-stone-600">Total Tagihan</span>
                        <span class="text-xl font-extrabold text-stone-900" x-text="formatRupiah(totalAmount)"></span>
                    </div>

                    <template x-if="paymentMethod === 'cash'">
                        <div class="flex items-center justify-between pt-1 border-t border-stone-100">
                            <span class="text-xs font-medium text-stone-500">Kembalian</span>
                            <span
                                :class="isCashInsufficient ? 'text-red-600' : 'text-emerald-700'"
                                class="text-sm font-bold"
                                x-text="isCashInsufficient ? 'Kurang ' + formatRupiah(totalAmount - (Number(cashReceived) || 0)) : formatRupiah(changeAmount)"
                            ></span>
                        </div>
                    </template>

                    <template x-if="paymentMethod === 'qris'">
                        <div class="flex items-center justify-between pt-1 border-t border-stone-100">
                            <span class="text-xs font-medium text-stone-500">Status QRIS</span>
                            <span class="text-xs font-semibold text-amber-700">Nominal pas (Konfirmasi manual)</span>
                        </div>
                    </template>
                </div>

                {{-- Pay Submit Button --}}
                <button
                    type="button"
                    @click="submitOrder()"
                    :disabled="!canSubmit"
                    class="w-full py-3 px-4 rounded-xl bg-amber-600 hover:bg-amber-700 disabled:bg-stone-300 disabled:text-stone-500 disabled:cursor-not-allowed text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2"
                >
                    <span x-show="!submitting">Proses Pembayaran</span>
                    <span x-show="submitting" x-cloak>Menyimpan Transaksi...</span>
                </button>
            </div>
        </aside>

        {{-- MODAL STRUK DIGITAL SEDERHANA --}}
        <div
            x-show="receipt !== null"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-stone-950/65"
        >
            <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl border border-stone-200 overflow-hidden">
                {{-- Receipt Printable Area --}}
                <div class="p-6 space-y-4">
                    <div class="text-center border-b border-dashed border-stone-300 pb-4">
                        <div class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-emerald-100 text-emerald-600 mb-2 no-print">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h3 class="text-base font-extrabold tracking-wide text-stone-900">KURT BEANS COFFEE</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Struk Pembayaran Digital</p>
                    </div>

                    <div class="text-xs space-y-1 text-stone-600">
                        <div class="flex justify-between">
                            <span>No. Invoice</span>
                            <span class="font-mono font-bold text-stone-900" x-text="receipt?.invoice_number"></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Waktu</span>
                            <span x-text="receipt?.created_at"></span>
                        </div>
                        <div class="flex justify-between">
                            <span>Kasir</span>
                            <span x-text="receipt?.cashier_name"></span>
                        </div>
                        <template x-if="receipt?.customer_name">
                            <div class="flex justify-between">
                                <span>Pelanggan</span>
                                <span class="font-semibold text-stone-900" x-text="receipt?.customer_name"></span>
                            </div>
                        </template>
                    </div>

                    <div class="border-t border-b border-dashed border-stone-300 py-3 space-y-2">
                        <template x-for="(item, i) in (receipt?.items || [])" :key="i">
                            <div class="text-xs">
                                <div class="flex justify-between font-semibold text-stone-900">
                                    <span>
                                        <span x-text="item.quantity"></span>x <span x-text="item.product_name"></span>
                                    </span>
                                    <span x-text="formatRupiah(item.subtotal)"></span>
                                </div>
                                <div class="text-[11px] text-stone-500 flex justify-between">
                                    <span x-text="'@ ' + formatRupiah(item.unit_price)"></span>
                                    <span x-show="item.notes" class="italic" x-text="item.notes"></span>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="text-xs space-y-1.5">
                        <div class="flex justify-between text-sm font-extrabold text-stone-900">
                            <span>TOTAL</span>
                            <span x-text="formatRupiah(receipt?.total_amount || 0)"></span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Metode Bayar</span>
                            <span class="font-semibold text-stone-900" x-text="receipt?.payment_method_label"></span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Dibayar</span>
                            <span x-text="formatRupiah(receipt?.cash_received || 0)"></span>
                        </div>
                        <div class="flex justify-between text-stone-600">
                            <span>Kembalian</span>
                            <span class="font-bold text-emerald-700" x-text="formatRupiah(receipt?.change_amount || 0)"></span>
                        </div>
                    </div>

                    <p class="text-center text-[11px] text-stone-400 pt-2">
                        Terima kasih telah berkunjung ke Kurt Beans Coffee!
                    </p>
                </div>

                {{-- Modal Actions --}}
                <div class="bg-stone-50 border-t border-stone-200 px-6 py-3.5 flex items-center gap-2 no-print">
                    <button
                        type="button"
                        @click="window.print()"
                        class="flex-1 py-2.5 px-3 rounded-lg border border-stone-300 bg-white hover:bg-stone-100 text-stone-700 text-xs font-semibold transition"
                    >
                        Cetak Struk
                    </button>
                    <button
                        type="button"
                        @click="startNewTransaction()"
                        class="flex-1 py-2.5 px-3 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-sm transition"
                    >
                        Transaksi Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function posApp({ products, categories, checkoutUrl }) {
            return {
                products,
                categories,
                checkoutUrl,
                selectedCategory: null,
                search: '',
                cart: [],
                customerName: '',
                paymentMethod: 'cash',
                cashReceived: '',
                submitting: false,
                errorMessage: '',
                receipt: null,

                get filteredProducts() {
                    const q = this.search.trim().toLowerCase();
                    return this.products.filter((p) => {
                        const matchCat = this.selectedCategory === null || p.category_id === this.selectedCategory;
                        const matchSearch = q === '' || p.name.toLowerCase().includes(q);
                        return matchCat && matchSearch;
                    });
                },

                get totalItems() {
                    return this.cart.reduce((sum, item) => sum + item.quantity, 0);
                },

                get totalAmount() {
                    return this.cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                },

                get numericCashReceived() {
                    const val = Number(this.cashReceived);
                    return Number.isFinite(val) ? val : 0;
                },

                get isCashInsufficient() {
                    if (this.paymentMethod !== 'cash' || this.totalAmount <= 0) return false;
                    return this.numericCashReceived < this.totalAmount;
                },

                get changeAmount() {
                    if (this.paymentMethod !== 'cash') return 0;
                    return Math.max(0, this.numericCashReceived - this.totalAmount);
                },

                get canSubmit() {
                    if (this.submitting || this.cart.length === 0 || this.totalAmount <= 0) {
                        return false;
                    }
                    if (this.paymentMethod === 'cash') {
                        return this.cashReceived !== '' && this.numericCashReceived >= this.totalAmount;
                    }
                    return true;
                },

                getCartQty(productId) {
                    const found = this.cart.find((i) => i.product_id === productId);
                    return found ? found.quantity : 0;
                },

                addToCart(product) {
                    this.errorMessage = '';
                    const existing = this.cart.find((i) => i.product_id === product.id);
                    if (existing) {
                        existing.quantity += 1;
                    } else {
                        this.cart.push({
                            product_id: product.id,
                            name: product.name,
                            price: product.price,
                            quantity: 1,
                            notes: '',
                        });
                    }
                },

                incrementQty(index) {
                    this.cart[index].quantity += 1;
                },

                decrementQty(index) {
                    if (this.cart[index].quantity > 1) {
                        this.cart[index].quantity -= 1;
                    } else {
                        this.cart.splice(index, 1);
                    }
                },

                removeItem(index) {
                    this.cart.splice(index, 1);
                },

                clearCart() {
                    this.cart = [];
                    this.customerName = '';
                    this.cashReceived = '';
                    this.errorMessage = '';
                },

                selectPaymentMethod(method) {
                    this.paymentMethod = method;
                    this.errorMessage = '';
                },

                formatRupiah(amount) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID', {
                        maximumFractionDigits: 0,
                    }).format(Number(amount) || 0);
                },

                async submitOrder() {
                    if (!this.canSubmit) return;

                    this.submitting = true;
                    this.errorMessage = '';

                    const payload = {
                        customer_name: this.customerName.trim() || null,
                        payment_method: this.paymentMethod,
                        cash_received: this.paymentMethod === 'cash' ? this.numericCashReceived : this.totalAmount,
                        items: this.cart.map((item) => ({
                            product_id: item.product_id,
                            quantity: item.quantity,
                            notes: item.notes.trim() || null,
                        })),
                    };

                    try {
                        const res = await fetch(this.checkoutUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            },
                            body: JSON.stringify(payload),
                        });

                        const data = await res.json();

                        if (!res.ok) {
                            const firstError = data.errors
                                ? Object.values(data.errors).flat()[0]
                                : (data.message || 'Gagal memproses transaksi.');
                            this.errorMessage = firstError;
                            return;
                        }

                        this.receipt = data.order;
                    } catch (err) {
                        this.errorMessage = 'Terjadi gangguan koneksi saat menyimpan transaksi.';
                    } finally {
                        this.submitting = false;
                    }
                },

                startNewTransaction() {
                    this.receipt = null;
                    this.clearCart();
                    this.paymentMethod = 'cash';
                },
            };
        }
    </script>
</x-app-layout>
