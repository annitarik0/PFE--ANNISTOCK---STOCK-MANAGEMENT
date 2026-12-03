<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1220">
    <title>{{ $title ?? 'Sign in' }} · ANNISTOCK</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        {{-- Brand panel --}}
        <section class="relative hidden overflow-hidden border-r border-line bg-well lg:flex lg:flex-col lg:justify-between lg:p-12" aria-hidden="true">
            <div class="pointer-events-none absolute inset-0 opacity-[0.07]"
                 style="background-image: linear-gradient(#F5F1E8 1px, transparent 1px), linear-gradient(90deg, #F5F1E8 1px, transparent 1px); background-size: 48px 48px;"></div>
            <div class="pointer-events-none absolute -right-40 -top-40 h-[28rem] w-[28rem] rounded-full bg-gold/10 blur-3xl"></div>
            <x-logo size="lg" class="relative" />
            <div class="relative max-w-md">
                <p class="eyebrow mb-4 text-gold">Inventory, kept honest</p>
                <p class="font-display text-5xl leading-[1.05] text-cream">Every unit counted.<br><span class="italic text-gold">Every move</span> on record.</p>
                <div class="gold-rule my-8 w-40"></div>
                <dl class="grid grid-cols-3 gap-6 text-sm">
                    <div><dt class="text-muted">Stock</dt><dd class="mt-1 font-display text-xl text-cream">Live</dd></div>
                    <div><dt class="text-muted">Orders</dt><dd class="mt-1 font-display text-xl text-cream">Tracked</dd></div>
                    <div><dt class="text-muted">History</dt><dd class="mt-1 font-display text-xl text-cream">Complete</dd></div>
                </dl>
            </div>
            <p class="relative text-xs text-muted">ANNISTOCK · Stock management for small businesses</p>
        </section>

        {{-- Form --}}
        <main class="flex items-center justify-center px-5 py-12 sm:px-8">
            <div class="w-full max-w-sm">
                <x-logo class="mb-10 lg:hidden" />
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>
