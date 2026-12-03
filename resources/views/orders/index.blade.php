@php($isAdmin = auth()->user()->isAdmin())
<x-app-layout :title="$title">
    <x-page-header :title="$title" eyebrow="Orders" :description="$isAdmin ? 'Every order placed, newest first.' : 'Orders you have placed.'">
        <x-slot:actions>
            <a href="{{ route('orders.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" />New order</a>
        </x-slot:actions>
    </x-page-header>

    <div class="card card-pad">
        <nav class="mb-4 flex flex-wrap gap-2" aria-label="Order status">
            @foreach ([null => 'All', 'pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                <a href="{{ route('orders.index', array_filter(['status' => $key ?: null])) }}" class="chip" @if ($status === ($key ?: null)) aria-current="true" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        @if ($orders->isEmpty())
            <x-empty-state icon="cart" title="No orders here" text="Orders you place will show up in this list.">
                <a href="{{ route('orders.create') }}" class="btn-primary">Place an order</a>
            </x-empty-state>
        @else
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">Order</th>
                            @if ($isAdmin)<th scope="col">Placed by</th>@endif
                            <th scope="col">Date</th>
                            <th scope="col" class="text-right">Items</th>
                            <th scope="col" class="text-right">Total</th>
                            <th scope="col">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $o)
                            <tr>
                                <td><a href="{{ route('orders.show', $o) }}" class="font-medium text-cream hover:text-gold">{{ $o->getDisplayName() }}</a><span class="block text-xs text-muted">#{{ $o->id }}</span></td>
                                @if ($isAdmin)<td class="text-muted">{{ $o->user?->name ?? '—' }}</td>@endif
                                <td class="whitespace-nowrap text-muted">{{ $o->created_at->format('d M Y') }}</td>
                                <td class="text-right tabular-nums">{{ $o->items_count }}</td>
                                <td class="text-right font-semibold tabular-nums text-cream">${{ number_format($o->total_amount, 2) }}</td>
                                <td><x-status-badge :status="$o->status" /></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $orders->links() }}</div>
        @endif
    </div>
</x-app-layout>
