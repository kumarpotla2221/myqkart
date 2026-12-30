<x-layouts.store title="Men's Lifestyle | MyQKART" store="lifestyle">
    <x-hero />
    <x-store-tabs store="lifestyle" />

    {{-- Categories: the blush band starts behind the heading --}}
    <section id="categories" class="relative isolate mt-10 md:mt-14 lg:mt-20">
        <div class="section-band absolute inset-x-0 top-[38px] -bottom-[26px] -z-10"></div>
        <div class="shell">
            <x-section-heading caption="Shop by category" title="Fill your wardrobe" action="View All" :href="route('products.index', ['store' => 'lifestyle'])" />
            <div class="rail mt-5 md:mt-[30px] md:grid md:grid-cols-3 md:gap-x-4 md:gap-y-8 lg:grid-cols-6 xl:gap-x-8">
                @foreach ($categories as $category)
                    <x-category-card :$category store="lifestyle" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Occasions --}}
    <section id="occasions" class="shell mt-16 mb-10 md:mt-24 md:mb-16 lg:mt-[143px] lg:mb-[71px]">
        <x-section-heading caption="Shop the look" title="Shop by occasion" action="All looks" :href="route('products.index', ['store' => 'lifestyle'])" />
        <div class="rail mt-5 md:mt-[21px] md:grid md:grid-cols-3 md:gap-x-4 md:gap-y-6 lg:grid-cols-6 xl:gap-x-8">
            @foreach ($occasions as $occasion)
                <a href="#" class="group block text-center">
                    <img src="{{ asset('images/'.$occasion['image']) }}" alt="" width="1152" height="864" loading="lazy" class="h-[144px] w-full rounded-card bg-mist object-cover transition group-hover:opacity-90">
                    <h3 class="mt-2 font-display text-[18px] leading-[30px] md:text-[24px] font-semibold">{{ $occasion['name'] }}</h3>
                </a>
            @endforeach
        </div>
    </section>

    <x-spotlight id="the-edit" caption="The edit" title="Outfits that work together" action="Shop the edit" :features="$outfits" store="lifestyle" band="lifestyle/spotlight-band.svg" />
    <x-best-sellers :products="$bestSellers" store="lifestyle" />
    <x-new-arrivals :products="$newArrivals" store="lifestyle" />

    {{-- Value packs --}}
    <section id="value-packs" class="shell mt-16 lg:mt-32">
        <x-section-heading caption="Bundle and save" title="Value packs" />
        <div class="rail mt-5 gap-6 [--rail-item:290px] md:mt-[30px] md:grid lg:grid-cols-3 xl:gap-8">
            @foreach ($valuePacks as $pack)
                {{-- Extra top padding keeps the title clear of the circle on narrow cards --}}
                <article class="relative overflow-hidden rounded-[24px] bg-mist px-7 pt-[150px] pb-7 md:pt-[76px] lg:pt-[150px] xl:h-[240px] xl:pt-[76px]">
                    <img src="{{ asset('images/lifestyle/offer-ring.svg') }}" alt="" width="232" height="232" class="absolute -top-[88px] -right-[88px] max-w-none">
                    <img src="{{ asset('images/lifestyle/offer-circle.svg') }}" alt="" width="180" height="180" class="absolute -top-[62px] -right-[62px] max-w-none">
                    <span aria-hidden="true" class="absolute top-[20px] right-[10px] w-[80px] text-center font-display text-[40px] leading-[50px] font-semibold text-white">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <h3 class="relative font-display text-[24px] leading-[30px] font-semibold">{{ $pack['name'] }}</h3>
                    <p class="relative mt-3 text-[16px] leading-[24px]">{{ $pack['detail'] }}</p>
                    <x-button href="#" class="relative mt-7" aria-label="Shop offer: {{ $pack['name'] }}">Shop offer</x-button>
                </article>
            @endforeach
        </div>
    </section>

    <x-store-banner class="mt-16 lg:mt-[208px]" :title="'Need Something'.PHP_EOL.'for your phone?'" action="Visit Mobile Store" :href="route('home')">
        <div class="pointer-events-none absolute bottom-[90px] left-1/2 aspect-[3/1] w-[calc(100%-2px)] max-w-[480px] -translate-x-1/2 lg:bottom-[19px] lg:left-[23.06%] lg:w-[58.43%] lg:max-w-none lg:translate-x-0">
            <img src="{{ asset('images/lifestyle/mobile-products.webp') }}" alt="Earbuds, charger, phone case, cable and power bank" width="2172" height="724" loading="lazy" class="size-full object-cover">
            <div class="absolute inset-0 bg-[linear-gradient(180.16deg,rgba(51,50,50,0)_31.762%,rgb(51,50,50)_99.583%)]"></div>
        </div>
    </x-store-banner>
</x-layouts.store>
