@php
$messages = array_filter([
    'success' => session('success'),
    'error' => session('error'),
    'warning' => session('warning'),
    'status' => is_string(session('status')) && ! str_contains((string) session('status'), '-') ? session('status') : null,
]);
$tone = ['success' => 'border-success/40 bg-success/10 text-success', 'error' => 'border-danger/40 bg-danger/10 text-danger', 'warning' => 'border-warning/40 bg-warning/10 text-warning', 'status' => 'border-info/40 bg-info/10 text-info'];
$icon = ['success' => 'check', 'error' => 'alert', 'warning' => 'alert', 'status' => 'info'];
@endphp
@foreach ($messages as $type => $message)
    <div x-data="{ show: true }" x-show="show" role="{{ $type === 'error' ? 'alert' : 'status' }}"
         class="mb-5 flex items-start gap-3 rounded-xl border px-4 py-3 text-sm {{ $tone[$type] }}">
        <x-icon :name="$icon[$type]" class="mt-0.5 h-4 w-4 shrink-0" />
        <p class="flex-1 text-cream">{{ $message }}</p>
        <button type="button" @click="show = false" class="-m-1 rounded p-1 text-muted hover:text-cream" aria-label="Dismiss message">
            <x-icon name="x" class="h-4 w-4" />
        </button>
    </div>
@endforeach
@if ($errors->any() && ($errors->has('order') || $errors->has('status')))
    <div role="alert" class="mb-5 flex items-start gap-3 rounded-xl border border-danger/40 bg-danger/10 px-4 py-3 text-sm">
        <x-icon name="alert" class="mt-0.5 h-4 w-4 shrink-0 text-danger" />
        <p class="text-cream">{{ $errors->first('order') ?: $errors->first('status') }}</p>
    </div>
@endif
