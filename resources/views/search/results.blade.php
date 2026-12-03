@php($total = collect($results)->sum(fn ($c) => $c->count()))
<x-app-layout title="Search">
    <x-page-header title="Search" eyebrow="Results" :description="$term === '' ? 'Type something to search.' : $total . ' ' . Str::plural('result', $total) . ' for “' . $term . '”'" />

    <form method="GET" action="{{ route('search') }}" class="card mb-6 flex gap-2 p-4" role="search">
        <label for="s-q" class="sr-only">Search</label>
        <input id="s-q" name="q" value="{{ $term }}" type="search" class="input" placeholder="Products, orders{{ auth()->user()->isAdmin() ? ', categories, users' : '' }}" autofocus>
        <button class="btn-primary"><x-icon name="search" class="h-4 w-4" />Search</button>
    </form>

    @if ($term !== '' && $total === 0)
        <div class="card"><x-empty-state icon="search" title="Nothing found" text="Check the spelling or try a shorter term." /></div>
    @endif

    <div class="grid gap-6 lg:grid-cols-2">
        @if ($results['products']->isNotEmpty())
            <section class="card card-pad" aria-labelledby="r-products">
                <h2 id="r-products" class="card-title">Products</h2>
                <ul class="mt-3 divide-y divide-line/60">
                    @foreach ($results['products'] as $p)
                        <li><a href="{{ route('products.show', $p) }}" class="flex items-center gap-3 rounded-lg px-2 py-3 hover:bg-raised/50">
                            <span class="flex-1"><span class="block text-cream">{{ $p->name }}</span><span class="text-xs text-muted">{{ $p->category?->name }}</span></span>
                            <x-stock-badge :product="$p" />
                        </a></li>
                    @endforeach
                </ul>
            </section>
        @endif
        @if ($results['orders']->isNotEmpty())
            <section class="card card-pad" aria-labelledby="r-orders">
                <h2 id="r-orders" class="card-title">Orders</h2>
                <ul class="mt-3 divide-y divide-line/60">
                    @foreach ($results['orders'] as $o)
                        <li><a href="{{ route('orders.show', $o) }}" class="flex items-center gap-3 rounded-lg px-2 py-3 hover:bg-raised/50">
                            <span class="flex-1"><span class="block text-cream">{{ $o->getDisplayName() }}</span><span class="text-xs text-muted">{{ $o->user?->name }} · {{ $o->created_at->format('d M Y') }}</span></span>
                            <x-status-badge :status="$o->status" />
                        </a></li>
                    @endforeach
                </ul>
            </section>
        @endif
        @if ($results['categories']->isNotEmpty())
            <section class="card card-pad" aria-labelledby="r-cats">
                <h2 id="r-cats" class="card-title">Categories</h2>
                <ul class="mt-3 divide-y divide-line/60">
                    @foreach ($results['categories'] as $c)
                        <li><a href="{{ route('categories.show', $c) }}" class="flex justify-between rounded-lg px-2 py-3 hover:bg-raised/50"><span class="text-cream">{{ $c->name }}</span><span class="text-sm text-muted">{{ $c->products_count }} products</span></a></li>
                    @endforeach
                </ul>
            </section>
        @endif
        @if ($results['users']->isNotEmpty())
            <section class="card card-pad" aria-labelledby="r-users">
                <h2 id="r-users" class="card-title">Users</h2>
                <ul class="mt-3 divide-y divide-line/60">
                    @foreach ($results['users'] as $u)
                        <li><a href="{{ route('users.show', $u) }}" class="flex items-center gap-3 rounded-lg px-2 py-3 hover:bg-raised/50"><x-avatar :user="$u" size="h-8 w-8" /><span class="flex-1 text-cream">{{ $u->name }}</span><span class="text-sm text-muted">{{ $u->email }}</span></a></li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-app-layout>
