@props(['variant' => 'primary', 'href' => null])
@php
    $classes = 'inline-flex shrink-0 cursor-pointer items-center justify-center whitespace-nowrap px-[22px] py-[10px] text-[18px] leading-[22px] max-md:min-h-[44px] max-md:px-[18px] max-md:text-[16px] font-semibold transition hover:opacity-85 active:scale-[.98] disabled:opacity-60 '.match ($variant) {
        'primary' => 'rounded-[20px] bg-brand text-cream',
        'light' => 'rounded-[20px] bg-cream text-ink',
        'outline' => 'rounded-[30px] border-[1.5px] border-ink text-ink',
        'outline-light' => 'rounded-[30px] border-[1.5px] border-cream text-cream',
    };
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button'])->class($classes) }}>{{ $slot }}</button>
@endif
