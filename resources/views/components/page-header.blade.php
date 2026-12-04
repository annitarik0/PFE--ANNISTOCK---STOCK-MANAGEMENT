@props(['title', 'eyebrow' => null, 'description' => null])
<div class="rise mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if ($eyebrow)<p class="eyebrow mb-1">{{ $eyebrow }}</p>@endif
        <h1 class="text-[1.9rem] leading-tight sm:text-[2.25rem]" style="letter-spacing:-0.035em">{{ $title }}</h1>
        @if ($description)<p class="mt-1.5 max-w-2xl text-muted">{{ $description }}</p>@endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
