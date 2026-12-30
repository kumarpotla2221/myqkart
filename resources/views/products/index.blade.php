@php
    $title = match (true) {
        $query !== '' => 'Results for “'.$query.'”',
        $category !== null => $category,
        $store === 'lifestyle' => "All Men's Lifestyle",
        $store === 'mobile' => 'All mobile accessories',
        default => 'All products',
    };
    $link = fn (array $filters) => route('products.index', array_filter(['q' => $query ?: null, ...$filters]));
    $chip = 'inline-flex min-h-[44px] items-center rounded-full border px-5 text-[16px] font-semibold whitespace-nowrap transition';
    $chipState = fn (bool $active) => $active ? 'border-ink bg-ink text-cream' : 'border-faint hover:border-ink';
@endphp
<x-layouts.store :title="$title.' | MyQKART'" :store="$store ?? 'mobile'">
    <div class="shell pt-4 pb-20 lg:pt-10 lg:pb-32">
        <h1 class="font-display text-[26px] leading-[1.25] font-bold break-words sm:text-[32px]">{{ $title }}</h1>
        <p class="mt-1 text-[16px] text-muted">{{ $products->count() }} {{ Str::plural('product', $products->count()) }}</p>

        <nav aria-label="Filter by store" class="rail mt-5 flex-wrap gap-3 [--rail-item:auto] max-md:flex-nowrap md:flex">
            @foreach ([[null, 'All'], ['mobile', 'Mobile'], ['lifestyle', 'Lifestyle']] as [$key, $label])
                <a href="{{ $link(['store' => $key]) }}" @if ($store === $key) aria-current="true" @endif class="{{ $chip }} {{ $chipState($store === $key) }}">{{ $label }}</a>
            @endforeach
        </nav>
        @if ($categories)
            <nav aria-label="Filter by category" class="rail mt-3 flex-wrap gap-3 [--rail-item:auto] max-md:flex-nowrap md:flex">
                @foreach ($categories as $name)
                    {{-- Choosing the active category again clears it --}}
                    <a href="{{ $link(['store' => $store, 'category' => $category === $name ? null : $name]) }}" @if ($category === $name) aria-current="true" @endif class="{{ $chip }} {{ $chipState($category === $name) }}">{{ $name }}</a>
                @endforeach
            </nav>
        @endif

        @if ($products->isEmpty())
            <div class="mt-10 rounded-card bg-mist px-6 py-14 text-center">
                <p class="font-display text-[24px] font-semibold">Nothing here yet</p>
                <p class="mt-2 mb-6 text-muted">{{ $query !== '' ? 'Try a shorter or more general search.' : 'We have no products in this category right now.' }}</p>
                <x-button :href="route('products.index')">See all products</x-button>
            </div>
        @else
            <h2 class="sr-only">Products</h2>
            <div class="mt-8 grid grid-cols-2 gap-x-4 gap-y-8 md:gap-x-8 md:gap-y-12 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($products as $slug => $product)
                    <x-product-card :$slug :$product />
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.store>
