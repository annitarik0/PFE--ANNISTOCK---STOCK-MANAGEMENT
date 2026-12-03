@props(['user', 'size' => 'h-9 w-9'])
@if ($user->image && str_starts_with($user->image, 'storage/'))
    <img src="{{ asset($user->image) }}" alt="" class="{{ $size }} shrink-0 rounded-full object-cover ring-1 ring-line">
@else
    <span class="{{ $size }} grid shrink-0 place-items-center rounded-full bg-gold/15 text-xs font-semibold text-gold ring-1 ring-gold/30" aria-hidden="true">
        {{ \Illuminate\Support\Str::of($user->name)->explode(' ')->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->join('') }}
    </span>
@endif
