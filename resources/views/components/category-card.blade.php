@props(['category', 'store' => 'mobile'])
<a href="{{ route('products.index', ['store' => $store, 'category' => $category['name']]) }}" class="group block">
    <img src="{{ asset('images/'.$category['image']) }}" alt="" width="1024" height="1024" loading="lazy" class="h-[148px] w-full rounded-card bg-placeholder object-cover transition group-hover:opacity-90 sm:h-[207px]">
    <h3 class="mt-3 pl-1 font-display text-[17px] leading-[22px] md:text-[20px] md:leading-[30px] font-semibold xl:text-[24px]">{{ $category['name'] }}</h3>
    <p class="mt-px pl-1 text-[14px] leading-[20px] md:text-[16px] md:leading-[24px] text-muted">{{ $category['detail'] }}</p>
</a>
