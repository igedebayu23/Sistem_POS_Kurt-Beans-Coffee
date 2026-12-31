@props(['title' => null, 'fullBleed' => false])

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' — ' : '' }}{{ config('app.name', 'Kurt Beans Coffee POS') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }

        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="font-sans antialiased bg-stone-50 text-stone-900">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        {{-- Mobile Backdrop --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            x-transition.opacity
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-stone-950/60 lg:hidden no-print"></div>

        {{-- Left Sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-stone-900 text-stone-100 flex flex-col transition-transform duration-200 ease-in-out lg:static lg:inset-auto shrink-0 no-print">
            {{-- Brand --}}
            <div class="h-16 px-5 flex items-center justify-between border-b border-stone-800">
                <a href="{{ route('pos.index') }}" class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-amber-600 flex items-center justify-center shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="font-bold text-sm tracking-wide text-white">Kurt Beans</div>
                        <div class="text-[11px] text-amber-400 font-medium">Coffee POS &amp; Stock</div>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden text-stone-400 hover:text-white p-1" aria-label="Tutup menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- Navigation --}}
            <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto">
                {{-- Dashboard dan kasir --}}
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-stone-400">
                        Operasional
                    </div>
                    <a
                        href="{{ route('dashboard') }}"
                        class="mb-1 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-amber-600 text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a
                        href="{{ route('pos.index') }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('pos.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        <span>Kasir POS</span>
                    </a>
                    <a
                        href="{{ route('orders.index') }}"
                        class="mt-1 flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('orders.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7h8m-8 4h8m-8 4h5M5 3h14a2 2 0 012 2v14l-4-2-5 2-5-2-4 2V5a2 2 0 012-2z" />
                        </svg>
                        <span>Riwayat Transaksi</span>
                    </a>
                </div>

                {{-- 2. Menu & Kategori --}}
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-stone-400">
                        Menu &amp; Kategori
                    </div>
                    <div class="space-y-1">
                        <a
                            href="{{ route('products.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('products.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span>Daftar Menu</span>
                        </a>
                        <a
                            href="{{ route('categories.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('categories.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            <span>Kategori Menu</span>
                        </a>
                    </div>
                </div>

                {{-- 3. Inventory & Belanja --}}
                <div>
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-stone-400">
                        Inventory &amp; Belanja
                    </div>
                    <div class="space-y-1">
                        <a
                            href="{{ route('ingredients.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('ingredients.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span>Master Bahan Baku</span>
                        </a>
                        <a
                            href="{{ route('stock-ins.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('stock-ins.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Catatan Stok Masuk</span>
                        </a>
                        <a
                            href="{{ route('stock-adjustments.index') }}"
                            class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition {{ request()->routeIs('stock-adjustments.*') ? 'bg-amber-600 text-white shadow-sm' : 'text-stone-300 hover:bg-stone-800 hover:text-white' }}">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M5.2 19h13.6c1.54 0 2.5-1.67 1.73-3L13.73 4.2c-.77-1.33-2.69-1.33-3.46 0L3.47 16c-.77 1.33.19 3 1.73 3z" />
                            </svg>
                            <span>Penyesuaian Stok</span>
                        </a>
                    </div>
                </div>
            </nav>

            {{-- Owner Account & Logout --}}
            <div class="p-4 border-t border-stone-800">
                <div class="flex items-center gap-3 mb-3 px-1">
                    <div class="w-9 h-9 rounded-full bg-stone-700 flex items-center justify-center text-amber-400 font-bold text-sm shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'O', 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <div class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-stone-400 truncate">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-stone-300 bg-stone-800 hover:bg-red-600 hover:text-white transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0">
            {{-- Mobile Top Bar --}}
            <header class="lg:hidden h-14 bg-white border-b border-stone-200 px-4 flex items-center justify-between sticky top-0 z-20 no-print">
                <button @click="sidebarOpen = true" class="p-2 -ml-2 text-stone-600 hover:text-stone-900 rounded-lg" aria-label="Buka navigasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="font-bold text-stone-900 text-sm">{{ $title ?? 'Kurt Beans Coffee POS' }}</span>
                <div class="w-8"></div>
            </header>

            {{-- Desktop Optional Page Header --}}
            @isset($header)
            <div class="bg-white border-b border-stone-200 px-6 py-4 no-print">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    {{ $header }}
                </div>
            </div>
            @endisset

            {{-- Main Slot --}}
            <main class="flex-1 {{ $fullBleed ? '' : 'p-4 sm:p-6' }}">
                @if (! $fullBleed)
                <div class="max-w-7xl mx-auto">
                    @if (session('success'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between no-print">
                        <span>{{ session('success') }}</span>
                    </div>
                    @endif

                    @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800 flex items-center justify-between no-print">
                        <span>{{ session('error') }}</span>
                    </div>
                    @endif

                    {{ $slot }}
                </div>
                @else
                {{ $slot }}
                @endif
            </main>
        </div>
    </div>
</body>

</html>