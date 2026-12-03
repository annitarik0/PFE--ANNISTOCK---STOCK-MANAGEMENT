@props(['size' => 'md', 'mark' => false])
@php($h = ['sm' => 'h-7', 'md' => 'h-8', 'lg' => 'h-11'][$size] ?? 'h-8')
{{-- ANNISTOCK wordmark: an "A" built from stacked stock bars, plus the name in Fraunces. --}}
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <svg class="{{ $h }} w-auto shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
        <rect x="1" y="1" width="38" height="38" rx="11" fill="#D4A84B" fill-opacity=".1" stroke="#D4A84B" stroke-opacity=".55"/>
        <path d="M11.5 30 20 10l8.5 20" stroke="#D4A84B" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
        <rect x="15.2" y="21.2" width="9.6" height="2.6" rx="1.3" fill="#F5F1E8"/>
        <rect x="13.6" y="25.4" width="12.8" height="2.6" rx="1.3" fill="#F5F1E8" fill-opacity=".7"/>
    </svg>
    @unless ($mark)
        <svg class="{{ $h }} w-auto" viewBox="0 0 150 40" role="img" aria-label="ANNISTOCK">
            <text x="0" y="27.5" font-family="'Fraunces Variable', Fraunces, Georgia, serif" font-size="21" font-weight="600" letter-spacing="1.6">
                <tspan fill="#F5F1E8">ANNI</tspan><tspan fill="#D4A84B">STOCK</tspan>
            </text>
        </svg>
    @endunless
</span>
