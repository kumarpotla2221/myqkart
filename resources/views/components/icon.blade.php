@props(['name'])
<svg {{ $attributes->class('size-6') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('home') <path d="M3 11 12 4l9 7M5.5 9.5V20h13V9.5M10 20v-6h4v6" /> @break
        @case('grid') <path d="M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z" /> @break
        @case('heart') <path d="M12 20S4 15 4 9.2A4.2 4.2 0 0 1 12 7a4.2 4.2 0 0 1 8 2.2C20 15 12 20 12 20Z" /> @break
        @case('user') <path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM4.5 20.5a7.5 7.5 0 0 1 15 0" /> @break
        @case('cart') <path d="M3 4h2.5l2.2 11h10l2.1-8H6.3M9 20h.01M17 20h.01" /> @break
    @endswitch
</svg>
