<x-layouts.store title="Your cart | MyQKART">
    <div class="shell pt-4 pb-20 lg:pt-10 lg:pb-32">
        <h1 class="font-display text-[26px] leading-[1.25] font-bold sm:text-[32px]">Your cart</h1>

        @if ($items->isEmpty())
            <div class="mt-8 rounded-card bg-mist px-6 py-14 text-center">
                <p class="font-display text-[24px] font-semibold">Your cart is empty</p>
                <p class="mt-2 mb-6 text-muted">Add something you like and it will show up here.</p>
                <x-button :href="route('products.index')">Start shopping</x-button>
            </div>
        @else
            <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_380px] lg:items-start">
                <ul class="divide-y divide-soft border-y border-soft">
                    @foreach ($items as $slug => $item)
                        <li class="flex gap-4 py-5 sm:gap-6">
                            <img src="{{ asset('images/'.$item['image']) }}" alt="" width="1024" height="1024" class="size-[96px] shrink-0 rounded-card bg-placeholder object-cover sm:size-[132px]">
                            <div class="flex min-w-0 grow flex-col">
                                <div class="flex flex-col justify-between gap-x-4 sm:flex-row">
                                    <h2 class="font-display text-[18px] leading-[24px] font-semibold sm:text-[24px] sm:leading-[30px]">{{ $item['name'] }}</h2>
                                    <p class="font-display text-[18px] leading-[28px] font-semibold sm:text-[24px]">₹{{ number_format($item['price'] * $item['quantity']) }}</p>
                                </div>
                                <p class="text-[14px] text-muted">₹{{ number_format($item['price']) }} each</p>
                                <form method="POST" action="{{ route('cart.update', $slug) }}" class="mt-auto flex items-center justify-between pt-3">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex items-center rounded-full bg-mist text-[18px] font-semibold">
                                        <button name="quantity" value="{{ $item['quantity'] - 1 }}" aria-label="One less {{ $item['name'] }}" class="size-[44px] cursor-pointer rounded-full hover:bg-placeholder">−</button>
                                        <span class="min-w-[28px] text-center"><span class="sr-only">Quantity </span>{{ $item['quantity'] }}</span>
                                        <button name="quantity" value="{{ $item['quantity'] + 1 }}" aria-label="One more {{ $item['name'] }}" @disabled($item['quantity'] >= 99) class="size-[44px] cursor-pointer rounded-full hover:bg-placeholder disabled:opacity-40">+</button>
                                    </div>
                                    <button name="quantity" value="0" aria-label="Remove {{ $item['name'] }}" class="min-h-[44px] cursor-pointer px-2 text-[16px] font-semibold underline underline-offset-4 hover:text-brand">Remove</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <aside aria-label="Order summary" class="rounded-[24px] bg-mist p-7 lg:sticky lg:top-28">
                    <h2 class="font-display text-[24px] font-semibold">Order summary</h2>
                    <p class="mt-4 flex justify-between text-[18px] font-semibold"><span>Total ({{ $items->sum('quantity') }} {{ Str::plural('item', $items->sum('quantity')) }})</span><span>₹{{ number_format($total) }}</span></p>
                    <x-button class="mt-6 w-full" disabled>Checkout coming soon</x-button>
                    <x-button :href="route('products.index')" variant="outline" class="mt-3 w-full">Continue shopping</x-button>
                </aside>
            </div>
        @endif
    </div>
</x-layouts.store>
