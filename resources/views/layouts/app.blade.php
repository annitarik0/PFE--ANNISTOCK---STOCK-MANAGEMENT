@php
    $user = auth()->user();
    $isAdmin = $user->isAdmin();
    $nav = [
        ['Overview', 'dashboard', 'dashboard', ['dashboard']],
        ['Products', 'products.index', 'box', ['products.*', 'stock.create']],
        ['New order', 'orders.create', 'plus', ['orders.create']],
        [$isAdmin ? 'Orders' : 'My orders', 'orders.index', 'cart', ['orders.index', 'orders.show', 'orders.my']],
    ];
    $adminNav = [
        ['Stock movements', 'stock.index', 'history', ['stock.index']],
        ['Categories', 'categories.index', 'tag', ['categories.*']],
        ['Users', 'users.index', 'users', ['users.*']],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B1220">
    <title>{{ $title ? $title . ' · ' : '' }}ANNISTOCK</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="h-full" x-data="{ nav: false }" @keydown.escape.window="nav = false">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-gold focus:px-4 focus:py-2 focus:text-ink">Skip to content</a>

    {{-- Mobile overlay --}}
    <div x-cloak x-show="nav" x-transition.opacity class="fixed inset-0 z-30 bg-ink/80 backdrop-blur-sm lg:hidden" @click="nav = false"></div>

    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-line bg-well transition-transform duration-200 lg:translate-x-0"
           :class="nav && 'translate-x-0'" aria-label="Main navigation">
        <div class="flex h-16 items-center justify-between px-5">
            <a href="{{ route('dashboard') }}" class="rounded-lg"><x-logo /></a>
            <button type="button" class="btn-ghost -mr-2 px-2 lg:hidden" @click="nav = false" aria-label="Close menu"><x-icon name="x" /></button>
        </div>
        <div class="gold-rule mx-5"></div>

        <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-5">
            @foreach ($nav as [$label, $route, $icon, $patterns])
                <a href="{{ route($route) }}" class="nav-link" @if (request()->routeIs(...$patterns)) aria-current="page" @endif>
                    <x-icon :name="$icon" />
                    <span class="flex-1">{{ $label }}</span>
                    @if ($route === 'products.index' && $shellLowStock > 0)
                        <span class="rounded-full bg-warning/15 px-2 py-0.5 text-xs font-semibold text-warning" title="Products low or out of stock">{{ $shellLowStock }}<span class="sr-only"> need restocking</span></span>
                    @endif
                </a>
            @endforeach

            @if ($isAdmin)
                <p class="eyebrow px-3 pb-2 pt-6">Administration</p>
                @foreach ($adminNav as [$label, $route, $icon, $patterns])
                    <a href="{{ route($route) }}" class="nav-link" @if (request()->routeIs(...$patterns)) aria-current="page" @endif>
                        <x-icon :name="$icon" />
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            @endif
        </nav>

        <div class="border-t border-line p-3">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-lg p-2 hover:bg-raised/60">
                <x-avatar :user="$user" />
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-semibold text-cream">{{ $user->name }}</span>
                    <span class="block text-xs capitalize text-muted">{{ $user->role }}</span>
                </span>
            </a>
        </div>
    </aside>

    <div class="flex min-h-full flex-col lg:pl-72">
        {{-- Top bar --}}
        <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-line bg-ink/85 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button type="button" class="btn-ghost -ml-2 px-2 lg:hidden" @click="nav = true" aria-label="Open menu" aria-controls="sidebar" :aria-expanded="nav.toString()">
                <x-icon name="menu" />
            </button>

            <div class="relative max-w-md flex-1" x-data="quickSearch" @click.outside="open = false">
                <form action="{{ route('search') }}" method="GET" role="search">
                    <label for="quick-search" class="sr-only">Search products, orders{{ $isAdmin ? ', categories and users' : '' }}</label>
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
                    <input id="quick-search" name="q" type="search" autocomplete="off" placeholder="Search…" x-model="q" @input="fetch()"
                           @keydown.arrow-down.prevent="move(1)" @keydown.arrow-up.prevent="move(-1)" @keydown.enter.prevent="go()"
                           role="combobox" aria-autocomplete="list" aria-controls="quick-search-list" :aria-expanded="open.toString()" :aria-activedescendant="active >= 0 ? 'qs-' + active : null"
                           class="input h-10 rounded-full border-line bg-well py-0 pl-9 pr-4">
                </form>
                <ul id="quick-search-list" x-cloak x-show="open" role="listbox"
                    class="absolute left-0 right-0 top-12 z-30 max-h-80 overflow-y-auto rounded-xl border border-line bg-surface p-1.5 shadow-card">
                    <template x-for="(r, i) in results" :key="r.url">
                        <li role="option" :id="'qs-' + i" :aria-selected="(i === active).toString()">
                            <a :href="r.url" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm" :class="i === active ? 'bg-raised' : 'hover:bg-raised/60'">
                                <span class="w-16 shrink-0 text-xs font-semibold uppercase tracking-wider text-gold" x-text="r.type"></span>
                                <span class="min-w-0 flex-1 truncate text-cream" x-text="r.title"></span>
                                <span class="shrink-0 text-xs text-muted" x-text="r.meta"></span>
                            </a>
                        </li>
                    </template>
                    <li x-show="!results.length" class="px-3 py-2 text-sm text-muted">No matches</li>
                </ul>
            </div>

            <div class="ml-auto flex items-center gap-1">
                @if ($isAdmin)
                    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                        <button type="button" class="btn-ghost relative px-2.5" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="true"
                                aria-label="Notifications{{ $shellUnread ? ', ' . $shellUnread . ' unread' : '' }}">
                            <x-icon name="bell" />
                            @if ($shellUnread)
                                <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-gold ring-2 ring-ink"></span>
                            @endif
                        </button>
                        <div x-cloak x-show="open" x-transition.origin.top.right class="absolute right-0 top-12 w-[min(22rem,calc(100vw-2rem))] rounded-xl border border-line bg-surface shadow-card">
                            <div class="flex items-center justify-between border-b border-line px-4 py-3">
                                <p class="font-display text-base">Activity</p>
                                @if ($shellUnread)
                                    <form method="POST" action="{{ route('notifications.markAllRead') }}">@csrf
                                        <button class="text-xs font-semibold text-gold hover:text-gold-hover">Mark all read</button>
                                    </form>
                                @endif
                            </div>
                            <ul class="max-h-96 divide-y divide-line/60 overflow-y-auto">
                                @forelse ($shellNotifications as $n)
                                    <li>
                                        <a href="{{ route('notifications.read', $n) }}" class="flex gap-3 px-4 py-3 hover:bg-raised/50">
                                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full {{ $n->is_read ? 'bg-line' : 'bg-gold' }}"></span>
                                            <span class="min-w-0">
                                                <span class="block text-sm font-semibold text-cream">{{ $n->title ?: 'Update' }}</span>
                                                <span class="block text-sm text-muted">{{ $n->message }}</span>
                                                <span class="mt-0.5 block text-xs text-muted">{{ $n->created_at?->diffForHumans() }}</span>
                                            </span>
                                        </a>
                                    </li>
                                @empty
                                    <li class="px-4 py-6 text-center text-sm text-muted">Nothing new yet.</li>
                                @endforelse
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" class="flex items-center gap-2 rounded-full p-1 pr-2 hover:bg-raised/60" @click="open = !open" :aria-expanded="open.toString()" aria-haspopup="true">
                        <x-avatar :user="$user" size="h-8 w-8" />
                        <span class="sr-only">Account menu for {{ $user->name }}</span>
                        <x-icon name="chevron-down" class="hidden h-4 w-4 text-muted sm:block" />
                    </button>
                    <div x-cloak x-show="open" x-transition.origin.top.right class="absolute right-0 top-12 w-60 rounded-xl border border-line bg-surface p-1.5 shadow-card">
                        <div class="px-3 py-2">
                            <p class="truncate text-sm font-semibold text-cream">{{ $user->name }}</p>
                            <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                        </div>
                        <div class="my-1 h-px bg-line"></div>
                        <a href="{{ route('profile.edit') }}" class="nav-link"><x-icon name="user" class="h-4 w-4" />Profile</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="nav-link w-full"><x-icon name="logout" class="h-4 w-4" />Sign out</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main id="main" class="flex-1 px-4 py-7 sm:px-6 lg:px-8 lg:py-9" tabindex="-1">
            <div class="mx-auto max-w-7xl">
                <x-flash />
                {{ $slot }}
            </div>
        </main>

        <footer class="px-4 pb-6 text-xs text-muted sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl border-t border-line pt-4">ANNISTOCK · Inventory management</div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
