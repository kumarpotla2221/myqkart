@props(['slug', 'product', 'size' => 'small'])
@php($large = $size === 'large')
<article {{ $attributes->class('group flex flex-col') }}>
    <div class="overflow-hidden rounded-card bg-placeholder">
        <img src="{{ asset('images/'.$product['image']) }}" alt="{{ $product['name'] }}" width="1024" height="1024" loading="lazy"
            @class(['w-full object-cover transition duration-300 motion-safe:group-hover:scale-[1.03]', 'h-[240px] md:h-[320px] xl:h-[380px]' => $large, 'h-[172px] sm:h-[260px] xl:h-[320px]' => ! $large])>
    </div>
    <h3 @class(['font-display font-semibold text-[17px] leading-[22px] md:text-[24px] md:leading-[30px]', 'mt-3 md:mt-[15px]' => $large, 'mt-3 md:mt-5' => ! $large])>{{ $product['name'] }}</h3>
    @if ($large && isset($product['detail']))
        <p class="mt-[2px] text-[14px] leading-[20px] text-muted md:text-[16px] md:leading-[24px]">{{ $product['detail'] }}</p>
    @endif
    <p @class(['text-[14px] leading-[21px] whitespace-pre', 'mt-1 md:mt-[7px]' => $large, 'mt-1 md:mt-[6px]' => ! $large])><span class="text-[17px] leading-none text-brand" aria-hidden="true">{{ str_repeat('★', $product['stars']).str_repeat('☆', 5 - $product['stars']) }}</span><span class="sr-only">Rated </span>  {{ $product['rating'] }} ({{ $product['reviews'] }})</p>
    <div @class(['mt-auto flex flex-col gap-2 pt-1 md:flex-row md:items-start md:justify-between md:gap-3', 'md:pt-[9px]' => $large, 'md:pt-0 md:pb-[14px] xl:pr-[2px]' => ! $large])>
        <p @class(['font-display font-semibold text-[20px] leading-[28px]', 'md:mt-[7px] md:text-[24px] md:leading-[30px]' => $large, 'md:mt-[11px] md:text-[28px] md:leading-[35px]' => ! $large])>₹{{ number_format($product['price']) }}</p>
        <form method="POST" action="{{ route('cart.store') }}" data-add-to-cart="{{ $product['name'] }}" @class(['md:-mt-[3px]' => ! $large])>
            @csrf
            <input type="hidden" name="product" value="{{ $slug }}">
            <x-button type="submit" class="max-md:w-full" aria-label="Add to Cart: {{ $product['name'] }}">Add to Cart</x-button>
        </form>
    </div>
</article>
