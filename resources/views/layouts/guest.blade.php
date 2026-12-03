<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F4F3F0">
    <title>{{ $title ?? 'Sign in' }} · ANNISTOCK</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full">
    <div class="mx-auto grid min-h-screen max-w-6xl items-center gap-10 px-5 py-10 lg:grid-cols-[1.1fr_1fr] lg:px-8">
        {{-- Brand side --}}
        <section class="hidden lg:block" aria-hidden="true">
            <x-logo size="lg" class="rise" />
            <p class="rise mt-10 max-w-md text-5xl font-semibold leading-[1.05] text-fg" style="letter-spacing:-0.04em; animation-delay:80ms">
                Every unit counted. Every move on record.
            </p>
            <p class="rise mt-5 max-w-sm text-lg text-muted" style="animation-delay:160ms">Stock, orders and restocking for small shops, in one place.</p>
            <div class="stagger mt-10 grid max-w-md grid-cols-3 gap-3">
                <div class="flame p-4"><p class="text-sm text-white/90">Stock</p><p class="mt-6 text-xl font-semibold">Live</p></div>
                <div class="card p-4"><p class="text-sm text-muted">Orders</p><p class="mt-6 text-xl font-semibold">Tracked</p></div>
                <div class="card p-4"><p class="text-sm text-muted">History</p><p class="mt-6 text-xl font-semibold">Complete</p></div>
            </div>
        </section>

        {{-- Form --}}
        <main class="rise card mx-auto w-full max-w-md p-7 sm:p-9" style="animation-delay:120ms">
            <x-logo class="mb-8 lg:hidden" />
            {{ $slot }}
        </main>
    </div>
</body>
</html>
