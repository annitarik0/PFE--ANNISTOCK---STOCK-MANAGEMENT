@props(['size' => 'md', 'mark' => false])
@php($h = ['sm' => 'h-7 w-7', 'md' => 'h-9 w-9', 'lg' => 'h-11 w-11'][$size] ?? 'h-9 w-9')
@php($gid = 'annistock-disc-' . \Illuminate\Support\Str::random(6))
@php($t = ['sm' => 'text-[15px]', 'md' => 'text-[17px]', 'lg' => 'text-xl'][$size] ?? 'text-[17px]')
{{-- ANNISTOCK mark: an "A" made of stacked stock bars on an orange disc. --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg class="{{ $h }} shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
        <defs>
            <linearGradient id="{{ $gid }}" x1="6" y1="4" x2="34" y2="38" gradientUnits="userSpaceOnUse">
                <stop stop-color="#F06A35"/><stop offset="1" stop-color="#B93D0B"/>
            </linearGradient>
        </defs>
        <circle cx="20" cy="20" r="20" fill="url(#{{ $gid }})"/>
        <path d="M12.5 28.5 20 11l7.5 17.5" stroke="#fff" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="15.6" y="20.4" width="8.8" height="2.6" rx="1.3" fill="#fff"/>
        <rect x="14" y="24.6" width="12" height="2.6" rx="1.3" fill="#fff" fill-opacity=".75"/>
    </svg>
    @unless ($mark)
        <span class="{{ $t }} font-semibold tracking-[-0.02em] text-fg">ANNISTOCK</span>
    @endunless
</span>
