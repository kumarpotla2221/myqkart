@php
    $item = 'relative flex min-h-[60px] flex-col items-center justify-center gap-1 text-[12px] leading-none font-semibold';
    $links = [
        ['Home', 'home', route('home'), request()->routeIs('home', 'lifestyle')],
        ['Shop', 'grid', route('products.index'), request()->routeIs('products.*')],
        ['Cart', 'cart', route('cart.index'), request()->routeIs('cart.*')],
        ['Wishlist', 'heart', '#', false],
        ['Account', 'user', '#', false],
    ];
@endphp
<nav aria-label="Main" data-bottom-nav class="fixed inset-x-0 bottom-0 z-40 grid grid-cols-5 border-t border-soft bg-cream pb-[env(safe-area-inset-bottom)] md:hidden">
    @foreach ($links as [$label, $icon, $href, $active])
        <a href="{{ $href }}" @if ($active) aria-current="page" @endif @class([$item, 'text-brand' => $active])>
            <x-icon :name="$icon" />
            {{ $label }}
            @if ($icon === 'cart')
                <span data-cart-count class="absolute top-1 left-1/2 ml-1 min-w-[18px] rounded-full bg-brand px-1 text-center text-[11px] leading-[18px] text-white">{{ array_sum(session('cart', [])) }}</span>
            @endif
        </a>
    @endforeach
</nav>
