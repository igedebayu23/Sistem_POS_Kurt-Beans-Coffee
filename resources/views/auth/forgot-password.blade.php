<x-guest-layout>
    <div class="space-y-5 rounded-2xl border border-white/25 bg-white/5 p-5 sm:p-6">
        <div class="flex flex-col items-center text-center">
            <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl border border-white/20 bg-white/10 text-amber-200">
                <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-amber-200">Bantuan akun</p>
            <h2 class="text-xl font-bold text-white">Lupa password?</h2>
            <p class="mt-2 max-w-sm text-sm leading-6 text-white/65">
                Tidak perlu khawatir. Admin siap membantu Anda mendapatkan kembali akses ke akun.
            </p>
        </div>

        <div class="rounded-xl border border-white/15 bg-white/10 p-4">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-white/15 bg-white/10 text-amber-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-8 6l-3 1 1-4a9 9 0 111.8 2.2L5 20z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-white">Hubungi admin</h3>
                    <p class="mt-1 text-sm leading-5 text-white/70">
                        Sampaikan email akun Owner Anda agar admin dapat membantu proses reset password.
                    </p>
                </div>
            </div>
        </div>

        <a
            href="{{ route('login') }}"
            class="inline-flex w-full items-center justify-center rounded-lg border border-white/15 bg-stone-950/70 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-black/20 transition hover:bg-stone-950 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 focus:ring-offset-stone-900"
        >
            Kembali ke halaman login
        </a>
    </div>
</x-guest-layout>
