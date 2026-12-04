<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#F4F3F0">
    <title>{{ $title ?? 'Sign in' }} · ANNISTOCK</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" as="image" href="{{ asset('media/login-poster.webp') }}" type="image/webp">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="guest min-h-full">
    {{-- Page backdrop: warm colour fields, a fine dot grid and film grain. --}}
    <div class="guest-backdrop" aria-hidden="true">
        <span class="orb orb-a"></span><span class="orb orb-b"></span><span class="orb orb-c"></span>
        <span class="dots"></span><span class="grain"></span>
    </div>

    <div class="mx-auto grid min-h-screen max-w-[1680px] gap-4 p-3 sm:p-4 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] lg:gap-6 lg:p-5">
        {{-- Stage: the rendered 3D loop with a few live-looking cards over it. --}}
        <section class="stage rise relative isolate h-[260px] overflow-hidden rounded-[28px] sm:h-[320px] lg:h-auto lg:min-h-[calc(100vh-2.5rem)] lg:rounded-[36px]" aria-label="ANNISTOCK">
            <video class="stage-media" autoplay muted loop playsinline preload="metadata"
                   poster="{{ asset('media/login-poster.webp') }}" data-stage-video aria-hidden="true">
                <source src="{{ asset('media/login-loop.webm') }}" type="video/webm">
                <source src="{{ asset('media/login-loop.mp4') }}" type="video/mp4">
            </video>
            <div class="stage-shade" aria-hidden="true"></div>

            <div class="relative flex h-full flex-col justify-between p-5 sm:p-7 lg:p-9">
                <div class="flex items-center justify-between gap-3">
                    <span class="glass-pill px-3 py-2"><x-logo /></span>
                    <span class="glass-pill hidden items-center gap-2 px-3.5 py-2 text-sm font-medium text-fg sm:inline-flex">
                        <span class="live-dot" aria-hidden="true"></span> Stock in sync
                    </span>
                </div>

                {{-- Floating cards: illustration only, not real data. --}}
                <div class="pointer-events-none absolute inset-0 hidden lg:block" aria-hidden="true">
                    <div class="float-card float-1" style="left:6%; top:22%">
                        <span class="chip-icon bg-success/15 text-success"><x-icon name="arrow-down" class="h-4 w-4" /></span>
                        <div><p class="text-[13px] text-muted">Goods received</p><p class="font-semibold text-fg">+24 units</p></div>
                    </div>
                    <div class="float-card float-2" style="right:5%; top:41%">
                        <span class="chip-icon bg-accent/15 text-accent"><x-icon name="alert" class="h-4 w-4" /></span>
                        <div class="w-40"><p class="text-[13px] text-muted">Low stock</p>
                            <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-line"><span class="meter block h-full w-[28%] rounded-full bg-accent"></span></div></div>
                    </div>
                    <div class="float-card float-3 hidden xl:flex" style="right:7%; top:61%">
                        <span class="chip-icon bg-fg text-white"><x-icon name="check" class="h-4 w-4" /></span>
                        <div><p class="text-[13px] text-muted">Order PO-1049</p><p class="font-semibold text-fg">Completed</p></div>
                    </div>
                </div>

                <div class="relative mt-auto hidden lg:block">
                    <p class="headline text-fg">
                        <span class="line"><span style="animation-delay:.15s">Every unit counted.</span></span>
                        <span class="line"><span style="animation-delay:.3s">Every move <em class="not-italic text-accent">on record.</em></span></span>
                    </p>
                    <p class="rise mt-4 max-w-md text-[17px] text-muted" style="animation-delay:.45s">Stock, orders and restocking for small shops, in one calm place.</p>
                </div>
            </div>
        </section>

        {{-- Form panel: same height, radius and glass as the stage, so the two read as one piece. --}}
        <main class="form-panel rise relative isolate flex flex-col overflow-hidden rounded-[28px] p-6 sm:p-9 lg:min-h-[calc(100vh-2.5rem)] lg:rounded-[36px] lg:p-12" style="animation-delay:.12s">
            <div class="form-halo" aria-hidden="true"></div>

            <div class="flex items-center justify-between gap-3 text-[13px] text-muted">
                <span class="glass-pill items-center gap-2 px-3 py-1.5 font-medium text-fg">
                    <x-icon name="shield" class="h-4 w-4 text-success" /> Secure sign-in
                </span>
                <span class="hidden sm:inline">Inventory management</span>
            </div>

            <div class="mx-auto flex w-full max-w-[400px] flex-1 flex-col justify-center py-10 lg:py-6">
                {{ $slot }}
            </div>

            <div class="flex items-center justify-between gap-3 border-t border-fg/[0.06] pt-5 text-[13px] text-muted">
                <span>&copy; {{ date('Y') }} ANNISTOCK</span>
                <span>Built for small shops</span>
            </div>
        </main>
    </div>

</body>
</html>
