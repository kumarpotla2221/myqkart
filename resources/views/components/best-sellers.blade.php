@props(['products', 'store' => 'mobile'])
<section id="best-sellers" class="section-band py-10 md:mt-10 md:py-16 lg:mt-16">
    <div class="shell">
        <x-section-heading caption="Customer picks" title="Best sellers" action="View all products" :href="route('products.index', ['store' => $store])" raised />
        <div class="rail mt-5 gap-x-8 gap-y-12 [--rail-item:240px] md:mt-[27px] md:grid md:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $slug => $product)
                <x-product-card :$slug :$product size="large" />
            @endforeach
        </div>
    </div>
</section>
