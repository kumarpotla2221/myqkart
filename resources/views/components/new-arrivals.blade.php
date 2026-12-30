@props(['products', 'store' => 'mobile'])
<section id="new-arrivals" class="shell pt-10 lg:pt-16">
    <x-section-heading caption="Just in" title="New arrivals" action="Shop new" :href="route('products.index', ['store' => $store])" raised />
    <div class="mt-5 grid grid-cols-2 gap-x-4 gap-y-8 md:mt-[27px] md:gap-x-8 md:gap-y-12 lg:grid-cols-3 xl:grid-cols-4">
        @foreach ($products as $slug => $product)
            <x-product-card :$slug :$product />
        @endforeach
    </div>
</section>
