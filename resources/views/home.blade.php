<x-layouts.store title="MyQKART | Mobile accessories and men's lifestyle">
    <x-hero />
    <x-store-tabs />

    {{-- Categories --}}
    <section id="categories" class="shell mt-10 md:mt-14 lg:mt-20">
        <x-section-heading caption="Shop by category" title="Accessories for every phone" action="View All" :href="route('products.index', ['store' => 'mobile'])" />
        <div class="rail mt-5 md:mt-[30px] md:grid md:grid-cols-3 md:gap-x-4 md:gap-y-8 lg:grid-cols-5 lg:gap-x-8">
            @foreach ($categories as $category)
                <x-category-card :$category />
            @endforeach
        </div>
    </section>

    {{-- Phone brands --}}
    <section id="brands" class="section-band mt-8 py-10 md:mt-14 md:py-16 lg:mt-[79px]">
        <div class="shell">
            <x-section-heading caption="Android" title="Shop by phone brand" action="View All" :href="route('products.index', ['store' => 'mobile'])" />
            <div class="mt-5 grid grid-cols-3 gap-3 md:mt-[21px] md:gap-4 lg:grid-cols-6 xl:gap-9">
                @foreach ($brands as $brand)
                    <a href="#" class="relative block h-[80px] overflow-hidden rounded-card transition hover:opacity-90 sm:h-[144px]" style="background-color: {{ $brand['background'] }}">
                        <img src="{{ asset('images/'.$brand['image']) }}" alt="{{ $brand['name'] }}" loading="lazy"
                            @class(['absolute max-w-none', 'inset-0 size-full object-cover' => ! $brand['crop']])
                            @if ($brand['crop']) style="{{ $brand['crop'] }}" @endif>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <x-spotlight id="iphone" caption="iPhone Store" title="Made to fit your iPhone" action="View All" :features="$iphoneFeatures" band="home/spotlight-band.svg" />
    <x-best-sellers :products="$bestSellers" />
    <x-new-arrivals :products="$newArrivals" />

    <x-store-banner id="lifestyle" class="mt-16 lg:mt-[224px]" title="Step into Men's Lifestyle" detail="T-shirts, shirts, trousers, shoes, innerwear and accessories." action="Visit Lifestyle Store" :href="route('lifestyle')">
        <div class="pointer-events-none absolute bottom-[84px] left-1/2 aspect-[2/1] w-[calc(100%-2px)] max-w-[480px] -translate-x-1/2 lg:bottom-0 lg:left-[36.045%] lg:w-[44.18%] lg:max-w-none lg:translate-x-0">
            <img src="{{ asset('images/home/lifestyle-models.webp') }}" alt="Three men wearing casual shirts and jackets" width="1774" height="887" loading="lazy" class="size-full object-cover">
            <div class="absolute inset-0 bg-linear-to-b from-ink/0 from-50% to-ink"></div>
        </div>
    </x-store-banner>
</x-layouts.store>
