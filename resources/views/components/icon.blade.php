@props(['name' => 'arrow-right'])
<svg {{ $attributes->merge(['class' => 'icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('arrow-up-right')
            <path d="M6 18 18 6M6 6h12v12" />
            @break
        @case('arrow-left')
            <path d="M19 12H5m6-6-6 6 6 6" />
            @break
        @case('search')
            <circle cx="10.5" cy="10.5" r="6.5" /><path d="m16 16 4 4" />
            @break
        @case('menu')
            <path d="M4 7h16M4 12h16M4 17h16" />
            @break
        @case('close')
            <path d="m6 6 12 12M18 6 6 18" />
            @break
        @case('globe')
            <circle cx="12" cy="12" r="9" /><ellipse cx="12" cy="12" rx="4" ry="9" /><path d="M3 12h18" />
            @break
        @case('clock')
            <circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />
            @break
        @case('copy')
            <rect x="8" y="8" width="12" height="12" rx="2" /><path d="M16 8V4H4v12h4" />
            @break
        @default
            <path d="M5 12h14m-6-6 6 6-6 6" />
    @endswitch
</svg>
