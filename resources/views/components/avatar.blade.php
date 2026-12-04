@props(['user', 'size' => 'h-9 w-9'])
{{-- Uploaded files can vanish on the free host (disk wiped on restart): fall back to initials. --}}
@if ($user->image && str_starts_with($user->image, 'storage/') && \Illuminate\Support\Facades\Storage::disk('public')->exists(substr($user->image, 8)))
    <img src="{{ asset($user->image) }}" alt="" class="{{ $size }} shrink-0 rounded-full object-cover ring-2 ring-white">
@else
    <span class="{{ $size }} grid shrink-0 place-items-center rounded-full bg-fg text-xs font-semibold text-white ring-2 ring-white" aria-hidden="true">
        {{ \Illuminate\Support\Str::of($user->name)->explode(' ')->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->join('') }}
    </span>
@endif
