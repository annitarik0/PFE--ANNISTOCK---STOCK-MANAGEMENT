@props(['product'])
@php($s = $product->stock_status)
@if ($s === 'out')
    <span {{ $attributes->merge(['class' => 'badge badge-dot border-danger/40 bg-danger/10 text-danger']) }}>Out of stock</span>
@elseif ($s === 'low')
    <span {{ $attributes->merge(['class' => 'badge badge-dot border-warning/40 bg-warning/10 text-warning']) }}>Low · {{ $product->quantity }}</span>
@else
    <span {{ $attributes->merge(['class' => 'badge badge-dot border-success/40 bg-success/10 text-success']) }}>In stock · {{ $product->quantity }}</span>
@endif
