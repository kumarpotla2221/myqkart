@props(['store' => 'mobile'])
<header class="top-0 z-40 bg-cream lg:sticky">
<div class="mx-auto flex w-full max-w-[1440px] flex-wrap items-center justify-between gap-x-6 gap-y-2 px-5 py-3 md:gap-y-4 md:py-5 lg:h-24 lg:flex-nowrap lg:items-start lg:pt-6 lg:pb-0 xl:pr-[60px] xl:pl-[74px]">
    <div class="flex w-full items-center justify-between gap-8 md:w-auto lg:items-start">
        <a href="{{ route('home') }}" class="font-display text-[28px] leading-[48px] font-bold md:text-[32px] xl:w-[158px]">MyQKART</a>
        <nav aria-label="Store" class="flex h-[44px] w-[96px] shrink-0 rounded-[22px] bg-mist p-1 lg:mt-[5px]">
            <a href="{{ route('home') }}#departments" data-store-toggle="header" aria-label="Mobile accessories" @if ($store === 'mobile') aria-current="page" @endif
                @class(['relative h-[36px] w-[44px] rounded-[18px]', 'bg-brand text-cream' => $store === 'mobile'])>
                <span class="absolute top-[8px] left-[16.17px] h-[20px] w-[11.667px] rounded-[3.333px] border-[1.667px] border-current"></span>
            </a>
            <a href="{{ route('lifestyle') }}#departments" data-store-toggle="header" aria-label="Lifestyle" @if ($store === 'lifestyle') aria-current="page" @endif class="h-[36px] w-[44px]">
                <img src="{{ asset($store === 'lifestyle' ? 'images/lifestyle/toggle-lifestyle-active.svg' : 'images/home/toggle-lifestyle.svg') }}" alt="" width="44" height="36">
            </a>
        </nav>
    </div>

    <form role="search" action="{{ route('products.index') }}" class="relative order-last h-[54px] w-full lg:order-none lg:w-[430px] lg:min-w-0 lg:shrink">
        <input type="search" name="q" value="{{ request()->string('q') }}" aria-label="Search products" placeholder="Search accessories, clothing and more"
            class="size-full appearance-none rounded-[28px] bg-mist pr-[52px] pl-6 text-[16px] text-ink placeholder:text-ink placeholder:opacity-100 max-md:placeholder:text-[14px] [&::-webkit-search-cancel-button]:hidden">
        <button type="submit" aria-label="Search" class="absolute inset-y-0 right-0 grid w-[68px] cursor-pointer place-items-center rounded-r-[28px]">
            <span class="size-[20px] bg-brand mask-size-[20px_20px] mask-no-repeat" style="mask-image: url('{{ asset('images/home/search-mask.png') }}')"></span>
        </button>
    </form>

    <nav aria-label="Account" class="hidden text-[18px] leading-[22px] font-semibold whitespace-nowrap md:flex md:gap-6 lg:mt-[18px] xl:w-[300px] xl:justify-start xl:gap-0 xl:pl-[9px]">
        <a href="#" class="hover:text-brand xl:w-[120px]">Account</a>
        <a href="#" class="hover:text-brand xl:w-[100px]">Wishlist</a>
        <a href="{{ route('cart.index') }}" class="hover:text-brand">Cart (<span data-cart-count>{{ array_sum(session('cart', [])) }}</span>)</a>
    </nav>
</div>
</header>
