@props(['status'])
@php
$styles = [
    'pending' => 'border-warning/40 bg-warning/10 text-warning',
    'processing' => 'border-info/40 bg-info/10 text-info',
    'completed' => 'border-success/40 bg-success/10 text-success',
    'cancelled' => 'border-danger/40 bg-danger/10 text-danger',
];
@endphp
<span {{ $attributes->merge(['class' => 'badge badge-dot ' . ($styles[$status] ?? 'border-line text-muted')]) }}>{{ ucfirst($status) }}</span>
