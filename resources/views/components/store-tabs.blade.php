@props(['store' => 'mobile'])
@php
    $mobile = $store === 'mobile';
    $tab = 'relative block h-[64px] rounded-[32px] pl-[62px] max-sm:flex max-sm:items-center sm:pt-[12px] sm:pl-[68px]';
    $badge = fn (bool $active) => asset('images/home/'.($active ? 'badge-mobile.svg' : 'badge-lifestyle.svg'));
@endphp
<div id="departments" class="shell mt-6 sm:mt-12">
    <nav aria-label="Departments" class="mx-auto grid max-w-[640px] rounded-[38px] bg-cream p-[6px] shadow-[0px_8px_24px_0px_#33323229] grid-cols-2">
        <a href="{{ route('home') }}#departments" data-store-toggle="tabs" @if ($mobile) aria-current="page" @endif @class([$tab, 'bg-ink text-cream' => $mobile])>
            <img src="{{ $badge($mobile) }}" alt="" width="48" height="48" class="absolute top-[8px] left-[8px]">
            <span class="absolute top-[20px] left-[25px] h-[24px] w-[14px] rounded-[4px] border-2 border-current"></span>
            <span class="block font-display text-[14px] leading-[18px] sm:text-[18px] sm:leading-[23px] font-bold">Mobile Accessories</span>
            <span class="block text-[12px] max-sm:hidden leading-[15px]">Cases, glass, chargers, audio</span>
        </a>
        <a href="{{ route('lifestyle') }}#departments" data-store-toggle="tabs" @if (! $mobile) aria-current="page" @endif @class([$tab, 'bg-ink text-cream' => ! $mobile])>
            <img src="{{ $badge(! $mobile) }}" alt="" width="48" height="48" class="absolute top-[8px] left-[8px]">
            <img src="{{ asset($mobile ? 'images/home/icon-shirt.svg' : 'images/lifestyle/icon-shirt-light.svg') }}" alt="" width="25.7145" height="22.2857" class="absolute top-[20.85px] left-[19.14px]">
            <span class="block font-display text-[14px] leading-[18px] sm:text-[18px] sm:leading-[23px] font-bold">{{ $mobile ? 'Lifestyle' : "Men's Lifestyle" }}</span>
            <span class="block text-[12px] max-sm:hidden leading-[15px]">Clothing, footwear, essentials</span>
        </a>
    </nav>
</div>
