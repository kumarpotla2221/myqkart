@props(['title', 'action', 'href', 'detail' => null])
{{-- The slot holds the artwork, which rises above the top edge of the card. --}}
<section {{ $attributes->class('shell mb-16 lg:mb-32') }}>
    <div class="relative">
        <div class="relative overflow-hidden rounded-card bg-ink px-8 pt-14 pb-[270px] text-cream lg:h-[200px] lg:pt-[55px] lg:pb-0">
            <img src="{{ asset('images/home/banner-circle.svg') }}" alt="" width="120" height="120" class="absolute -top-[60px] -right-[60px] max-w-none">
            <img src="{{ asset('images/home/banner-ring.svg') }}" alt="" width="168" height="168" class="absolute -top-[84px] -right-[84px] max-w-none">
            <p class="pl-[2px] text-[12px] leading-[15px] text-mist">ALSO ON MYQKART</p>
            <h2 class="mt-[2px] font-display text-[28px] leading-[1.25] font-bold whitespace-pre-line lg:text-[24px] xl:text-[32px] xl:leading-[40px]">{{ $title }}</h2>
            @if ($detail)
                <p class="mt-[2px] text-[16px] leading-[24px] text-soft lg:max-w-[33%] xl:max-w-none">{{ $detail }}</p>
            @endif
        </div>
        {{ $slot }}
        <x-button :$href class="absolute bottom-6 left-8 lg:top-[79px] lg:right-8 lg:bottom-auto lg:left-auto">{{ $action }}</x-button>
    </div>
</section>
