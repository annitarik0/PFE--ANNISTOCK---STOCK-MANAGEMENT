@props(['title', 'eyebrow' => null, 'description' => null])
<div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        @if ($eyebrow)<p class="eyebrow mb-2">{{ $eyebrow }}</p>@endif
        <h1 class="text-3xl font-semibold sm:text-[2.1rem]">{{ $title }}</h1>
        @if ($description)<p class="mt-2 max-w-2xl text-muted">{{ $description }}</p>@endif
    </div>
    @isset($actions)
        <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
    @endisset
</div>
