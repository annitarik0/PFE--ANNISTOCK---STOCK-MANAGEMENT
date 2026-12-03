@props(['icon' => 'box', 'title', 'text' => null])
<div class="flex flex-col items-center px-6 py-12 text-center">
    <div class="mb-4 grid h-12 w-12 place-items-center rounded-full bg-well text-muted">
        <x-icon :name="$icon" />
    </div>
    <p class="text-base font-semibold text-fg">{{ $title }}</p>
    @if ($text)<p class="mt-1 max-w-sm text-sm text-muted">{{ $text }}</p>@endif
    @if ($slot->isNotEmpty())<div class="mt-5">{{ $slot }}</div>@endif
</div>
