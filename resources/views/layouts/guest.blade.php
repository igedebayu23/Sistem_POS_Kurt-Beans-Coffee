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
<body class="font-sans text-stone-900 antialiased bg-stone-900">
    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-14 h-14 rounded-2xl bg-amber-600 flex items-center justify-center shadow-lg mb-3">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8zM6 1v3M10 1v3M14 1v3" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Kurt Beans Coffee</h1>
            <p class="text-sm text-stone-400 mt-0.5">Point of Sale &amp; Inventory System</p>
        </div>

        <div class="w-full sm:max-w-md px-6 py-7 bg-white shadow-xl rounded-2xl border border-stone-200">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
