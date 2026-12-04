@props(['status'])
@php
$styles = [
    'pending' => 'border-warning/25 bg-warning/10 text-warning',
    'processing' => 'border-info/25 bg-info/10 text-info',
    'completed' => 'border-success/25 bg-success/10 text-success',
    'cancelled' => 'border-danger/25 bg-danger/10 text-danger',
];
@endphp
<span {{ $attributes->merge(['class' => 'badge badge-dot ' . ($styles[$status] ?? 'border-line text-muted')]) }}>{{ ucfirst($status) }}</span>
