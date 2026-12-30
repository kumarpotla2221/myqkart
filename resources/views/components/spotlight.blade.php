@props(['caption', 'title', 'action', 'features', 'band', 'store' => 'mobile'])
<section {{ $attributes->class('relative mt-[45px] overflow-hidden bg-[#333233] py-10 md:py-16 text-cream xl:pb-[66px]') }}>
    <img src="{{ asset('images/'.$band) }}" alt="" width="1440" height="648" class="absolute top-0 right-0 max-w-none">
    <div class="shell relative">
        <x-section-heading :$caption :$title :$action :href="route('products.index', ['store' => $store])" variant="light" />
        <div class="rail mt-5 gap-x-5 gap-y-8 [--rail-item:270px] md:mt-7 md:grid md:grid-cols-3">
            @foreach ($features as $feature)
                <a href="{{ isset($feature['category']) ? route('products.index', ['store' => $store, 'category' => $feature['category']]) : '#' }}" class="group block">
                    <img src="{{ asset('images/'.$feature['image']) }}" alt="" width="1120" height="895" loading="lazy" class="h-[220px] md:h-[260px] w-full rounded-card bg-[#4a4a4a] object-cover transition group-hover:opacity-90 xl:h-[360px]">
                    <h3 class="mt-[15px] pl-[7px] font-display text-[20px] leading-[26px] md:text-[24px] md:leading-[30px] font-semibold">{{ $feature['name'] }}</h3>
                    <p class="mt-[5px] pl-[7px] text-[16px] leading-[24px] xl:mb-[-3px]">{{ $feature['detail'] }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
