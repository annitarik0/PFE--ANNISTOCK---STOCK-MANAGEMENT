@php
    $isAdmin = auth()->user()->isAdmin();
    $money = fn ($v) => '$' . number_format($v, 2);
    $compact = fn ($v) => $v >= 10000 ? '$' . number_format($v / 1000, 1) . 'k' : '$' . number_format($v, 0);
@endphp
<x-app-layout title="Overview">
    <x-page-header :title="'Good ' . (now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening')) . ', ' . strtok(auth()->user()->name, ' ')"
                   eyebrow="{{ now()->format('l, j F Y') }}"
                   :description="$isAdmin ? 'Here is where your stock and orders stand today.' : 'Your orders and the items that are running low.'">
        <x-slot:actions>
            @if ($isAdmin)
                <a href="{{ route('products.create') }}" class="btn-secondary"><x-icon name="plus" class="h-4 w-4" />Product</a>
            @endif
            <a href="{{ route('orders.create') }}" class="btn-primary"><x-icon name="cart" class="h-4 w-4" />New order</a>
        </x-slot:actions>
    </x-page-header>

    {{-- KPI cards --}}
    @php
        $cards = $isAdmin ? [
            ['Stock value', $compact($kpis['stock_value']), number_format($kpis['units']) . ' units across ' . $kpis['products'] . ' products', 'coins', 'text-gold', route('products.index')],
            ['Low stock', $kpis['low_stock'], 'below their minimum level', 'alert', 'text-warning', route('products.index', ['stock' => 'low'])],
            ['Out of stock', $kpis['out_of_stock'], 'cannot be ordered', 'box', 'text-danger', route('products.index', ['stock' => 'out'])],
            ['Orders', $kpis['orders'], $kpis['pending'] . ' still open', 'cart', 'text-info', route('orders.index')],
            ['Revenue', $compact($kpis['revenue']), 'from completed orders', 'trend', 'text-success', route('orders.index', ['status' => 'completed'])],
        ] : [
            ['Products', $kpis['products'], number_format($kpis['units']) . ' units in stock', 'box', 'text-gold', route('products.index')],
            ['Low stock', $kpis['low_stock'], 'below their minimum level', 'alert', 'text-warning', route('products.index', ['stock' => 'low'])],
            ['Out of stock', $kpis['out_of_stock'], 'cannot be ordered', 'box', 'text-danger', route('products.index', ['stock' => 'out'])],
            ['My orders', $kpis['orders'], $kpis['pending'] . ' still open', 'cart', 'text-info', route('orders.index')],
        ];
    @endphp
    <section aria-label="Key figures" class="grid grid-cols-2 gap-3 sm:gap-4 {{ $isAdmin ? 'xl:grid-cols-5' : 'xl:grid-cols-4' }}">
        @foreach ($cards as [$label, $value, $sub, $icon, $tone, $href])
            <a href="{{ $href }}" class="card group relative overflow-hidden p-5 transition hover:border-gold/50">
                <div class="flex items-start justify-between">
                    <p class="eyebrow">{{ $label }}</p>
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-well {{ $tone }}"><x-icon :name="$icon" class="h-4 w-4" /></span>
                </div>
                <p class="figure mt-3">{{ $value }}</p>
                <p class="mt-1 text-sm text-muted">{{ $sub }}</p>
                <span class="absolute inset-x-0 bottom-0 h-0.5 origin-left scale-x-0 bg-gold transition-transform group-hover:scale-x-100"></span>
            </a>
        @endforeach
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Trend chart --}}
        <section class="card card-pad xl:col-span-2" aria-labelledby="trend-title">
            <div class="flex flex-wrap items-end justify-between gap-2">
                <div>
                    <h2 id="trend-title" class="card-title">{{ $isAdmin ? 'Revenue and orders' : 'My orders' }}</h2>
                    <p class="text-sm text-muted">Last six months · revenue counts completed orders</p>
                </div>
                <p class="figure text-2xl">{{ $money(collect($months)->sum('revenue')) }}</p>
            </div>
            <div class="mt-5 h-72">
                <canvas data-chart="trend" data-values="{{ json_encode(['labels' => array_column($months, 'label'), 'revenue' => array_column($months, 'revenue'), 'orders' => array_column($months, 'orders')]) }}"
                        role="img" aria-label="Bar and line chart of revenue and orders per month for the last six months"></canvas>
            </div>
            <table class="sr-only">
                <caption>Revenue and orders per month</caption>
                <tr><th>Month</th><th>Revenue</th><th>Orders</th></tr>
                @foreach ($months as $m)<tr><td>{{ $m['label'] }}</td><td>{{ $money($m['revenue']) }}</td><td>{{ $m['orders'] }}</td></tr>@endforeach
            </table>
        </section>

        {{-- Stock by category --}}
        <section class="card card-pad" aria-labelledby="cat-title">
            <h2 id="cat-title" class="card-title">Units by category</h2>
            <p class="text-sm text-muted">Where your stock sits</p>
            @if ($byCategory->isEmpty())
                <x-empty-state icon="layers" title="No stock yet" text="Add products to see the split." />
            @else
                <div class="mt-4 h-64">
                    <canvas data-chart="doughnut" data-values="{{ json_encode(['labels' => $byCategory->pluck('name'), 'values' => $byCategory->pluck('units')->map(fn ($v) => (int) $v)]) }}"
                            role="img" aria-label="Doughnut chart of units in stock by category: {{ $byCategory->map(fn ($c) => $c->name . ' ' . (int) $c->units)->join(', ') }}"></canvas>
                </div>
            @endif
        </section>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Low stock list --}}
        <section class="card card-pad" aria-labelledby="low-title">
            <div class="flex items-center justify-between">
                <h2 id="low-title" class="card-title">Needs restocking</h2>
                <a href="{{ route('products.index', ['stock' => 'low']) }}" class="text-sm font-semibold text-gold hover:text-gold-hover">View all</a>
            </div>
            <ul class="mt-4 space-y-1">
                @forelse ($lowStock as $p)
                    @php($pct = $p->min_stock > 0 ? min(100, round($p->quantity / $p->min_stock * 100)) : 100)
                    <li>
                        <a href="{{ $isAdmin ? route('stock.create', $p) : route('products.show', $p) }}" class="block rounded-lg px-2 py-2.5 hover:bg-raised/50">
                            <div class="flex items-center justify-between gap-3">
                                <span class="truncate text-sm font-medium text-cream">{{ $p->name }}</span>
                                <span class="shrink-0 text-sm tabular-nums {{ $p->quantity <= 0 ? 'text-danger' : 'text-warning' }}">{{ $p->quantity }} / {{ $p->min_stock }}</span>
                            </div>
                            <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-well" role="presentation">
                                <div class="h-full rounded-full {{ $p->quantity <= 0 ? 'bg-danger' : 'bg-warning' }}" style="width: {{ max(3, $pct) }}%"></div>
                            </div>
                        </a>
                    </li>
                @empty
                    <x-empty-state icon="check" title="All stocked" text="Every product is at or above its minimum." />
                @endforelse
            </ul>
        </section>

        {{-- Recent orders --}}
        <section class="card card-pad {{ $isAdmin ? '' : 'xl:col-span-2' }}" aria-labelledby="orders-title">
            <div class="flex items-center justify-between">
                <h2 id="orders-title" class="card-title">Recent orders</h2>
                <a href="{{ route('orders.index') }}" class="text-sm font-semibold text-gold hover:text-gold-hover">View all</a>
            </div>
            <ul class="mt-4 divide-y divide-line/60">
                @forelse ($recentOrders as $o)
                    <li>
                        <a href="{{ route('orders.show', $o) }}" class="flex items-center gap-3 rounded-lg px-2 py-3 hover:bg-raised/50">
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-medium text-cream">{{ $o->getDisplayName() }}</span>
                                <span class="block text-xs text-muted">{{ $o->user?->name }} · {{ $o->created_at->diffForHumans() }}</span>
                            </span>
                            <span class="text-sm tabular-nums text-cream">{{ $money($o->total_amount) }}</span>
                            <x-status-badge :status="$o->status" />
                        </a>
                    </li>
                @empty
                    <li><x-empty-state icon="cart" title="No orders yet" /></li>
                @endforelse
            </ul>
        </section>

        {{-- Recent movements --}}
        @if ($isAdmin)
            <section class="card card-pad" aria-labelledby="mov-title">
                <div class="flex items-center justify-between">
                    <h2 id="mov-title" class="card-title">Stock movements</h2>
                    <a href="{{ route('stock.index') }}" class="text-sm font-semibold text-gold hover:text-gold-hover">Journal</a>
                </div>
                <ul class="mt-4 space-y-1">
                    @forelse ($movements as $m)
                        <li class="flex items-center gap-3 rounded-lg px-2 py-2.5">
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg {{ $m->quantity >= 0 ? 'bg-success/10 text-success' : 'bg-danger/10 text-danger' }}">
                                <x-icon :name="$m->quantity >= 0 ? 'arrow-up' : 'arrow-down'" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-sm font-medium text-cream">{{ $m->product?->name }}</span>
                                <span class="block truncate text-xs text-muted">{{ $m->reason }} · {{ $m->created_at->diffForHumans() }}</span>
                            </span>
                            <span class="text-sm font-semibold tabular-nums {{ $m->quantity >= 0 ? 'text-success' : 'text-danger' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</span>
                        </li>
                    @empty
                        <li><x-empty-state icon="history" title="No movements yet" /></li>
                    @endforelse
                </ul>
            </section>
        @endif
    </div>
</x-app-layout>
