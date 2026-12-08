<x-guest-layout>
    <div class="rounded-2xl border border-white/25 bg-white/5 p-5 sm:p-6">
        <div class="mb-7 flex flex-col items-center text-center">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-amber-200">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v5a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 3v2m4-2v2m4-2v2" />
                </svg>
            </div>
            <div class="mt-3">
                <h1 class="text-xl font-semibold leading-tight tracking-wide text-white">Kurt Beans Coffee</h1>
                <p class="mt-1 text-[11px] font-medium uppercase tracking-[0.12em] text-white/60">Sistem Kasir &amp; Inventori</p>
            </div>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-white/85">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="owner@coffeeshop.com"
                    class="auth-input w-full border-0 border-b border-white/30 bg-transparent px-0 py-2.5 text-sm text-white shadow-none placeholder:text-white/40 focus:border-amber-300 focus:ring-0"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 !text-red-200" />
            </div>

            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-white/85">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="auth-input w-full border-0 border-b border-white/30 bg-transparent px-0 py-2.5 text-sm text-white shadow-none placeholder:text-white/40 focus:border-amber-300 focus:ring-0"
                >
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 !text-red-200" />
                <div class="mt-2 text-right">
                    <a
                        href="{{ route('password.request') }}"
                        class="rounded text-sm font-medium text-amber-200 hover:text-amber-100 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 focus:ring-offset-stone-900"
                    >
                        Lupa password?
                    </a>
                </div>
            </div>

            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="h-4 w-4 rounded border-white/40 bg-white/10 text-amber-400 shadow-sm focus:ring-amber-300 focus:ring-offset-0" name="remember">
                    <span class="ms-2 text-sm text-white/75">Ingat saya</span>
                </label>
            </div>

            <button
                type="submit"
                class="w-full rounded-lg border border-white/15 bg-stone-950/70 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-black/20 transition hover:bg-stone-950 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 focus:ring-offset-stone-900"
            >
                Masuk
            </button>
        </form>
    </div>
</x-guest-layout>
