@props(['icon' => 'box', 'title', 'text' => null])
<div class="flex flex-col items-center px-6 py-14 text-center">
    <div class="mb-4 grid h-12 w-12 place-items-center rounded-full border border-gold/40 bg-gold/10 text-gold">
        <x-icon :name="$icon" />
    </div>
    <p class="font-display text-lg text-cream">{{ $title }}</p>
    @if ($text)<p class="mt-1 max-w-sm text-sm text-muted">{{ $text }}</p>@endif
    @if ($slot->isNotEmpty())<div class="mt-5">{{ $slot }}</div>@endif
</div>
