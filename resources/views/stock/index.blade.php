<x-app-layout title="Stock movements">
    <x-page-header title="Stock movements" eyebrow="Journal" description="Every change to stock: orders, cancellations, deliveries and counts." />

    <div class="card card-pad">
        <nav class="mb-4 flex flex-wrap gap-2" aria-label="Movement type">
            @foreach ([null => 'All', 'in' => 'In', 'out' => 'Out', 'adjust' => 'Adjustments'] as $key => $label)
                <a href="{{ route('stock.index', array_filter(['type' => $key ?: null])) }}" class="chip" @if ($type === ($key ?: null)) aria-current="true" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        @if ($movements->isEmpty())
            <x-empty-state icon="history" title="No movements yet" />
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th scope="col">Date</th><th scope="col">Product</th><th scope="col">Type</th><th scope="col">Reason</th><th scope="col">By</th><th scope="col" class="text-right">Change</th><th scope="col" class="text-right">After</th></tr></thead>
                    <tbody>
                        @foreach ($movements as $m)
                            <tr>
                                <td class="whitespace-nowrap text-muted">{{ $m->created_at->format('d M Y, H:i') }}</td>
                                <td>@if ($m->product)<a href="{{ route('products.show', $m->product) }}" class="font-medium text-fg hover:text-accent">{{ $m->product->name }}</a>@else<span class="text-muted">Deleted product</span>@endif</td>
                                <td>@include('stock._type', ['type' => $m->type])</td>
                                <td class="text-fg">{{ $m->reason }} @if ($m->order)<a href="{{ route('orders.show', $m->order) }}" class="text-accent underline decoration-accent/50 underline-offset-2 hover:decoration-accent">{{ $m->order->getDisplayName() }}</a>@endif</td>
                                <td class="text-muted">{{ $m->user?->name ?? '—' }}</td>
                                <td class="text-right font-semibold tabular-nums {{ $m->quantity >= 0 ? 'text-success' : 'text-danger' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
                                <td class="text-right tabular-nums">{{ $m->stock_after }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $movements->links() }}</div>
        @endif
    </div>
</x-app-layout>
