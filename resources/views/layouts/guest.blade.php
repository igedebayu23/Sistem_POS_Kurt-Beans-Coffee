<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login — {{ config('app.name', 'Kurt Beans Coffee POS') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-white antialiased bg-stone-950">
    <div class="fixed inset-0 overflow-hidden" aria-hidden="true">
        <img
            src="{{ asset('images/coffee-login-background.jpeg') }}"
            alt=""
            class="h-full w-full scale-[1.02] object-cover object-[35%_center] blur-[2px] lg:object-left"
        >
        <div class="absolute inset-0 bg-stone-950/30"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-stone-950/35 via-stone-950/10 to-stone-950/20"></div>
    </div>

    <main class="relative flex min-h-screen w-full justify-end">
        <section class="flex min-h-screen w-full items-center justify-center px-6 py-10 sm:px-12 lg:w-1/2">
            <div class="w-full max-w-sm lg:w-[30rem] lg:max-w-none lg:-translate-x-12">
                @unless (request()->routeIs('login', 'password.request'))
                    <div class="mb-8 flex flex-col items-center text-center">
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
                @endunless

                {{ $slot }}

                @unless (request()->routeIs('password.request'))
                    <p class="mt-8 border-t border-white/15 pt-4 text-center text-xs text-white/45">
                        © {{ now()->year }} Kurt Beans Coffee
                    </p>
                @endunless
            </div>
        </section>
    </main>
</body>
</html>
