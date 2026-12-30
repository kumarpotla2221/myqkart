@props(['store' => 'mobile'])
@php
    $columns = [
        'Shop' => $store === 'lifestyle'
            ? ['T-Shirts and Shirts' => 'T-Shirts', 'Trousers' => 'Trousers', 'Footwear' => 'Footwear', 'Innerwear' => 'Innerwear', 'Accessories' => 'Accessories']
            : ['Cases & Pouches' => 'Cases & Pouches', 'Tempered Glass' => 'Screen Guards', 'Chargers and Cables' => 'Chargers', 'Audio' => 'Audio', 'Power Banks' => 'Power Banks'],
        'Help' => array_fill_keys(['Track order', 'Shipping', 'Returns and exchanges', 'FAQs', 'Contact us'], null),
    ];
    $contact = ['[Store address]', '[Phone number]', '[Email address]', '[Opening hours]'];
@endphp
<footer class="relative overflow-hidden bg-ink text-soft">
    <img src="{{ asset('images/home/footer-ring-lg.svg') }}" alt="" width="136" height="136" class="absolute -top-[68px] -left-[68px] max-w-none">
    <img src="{{ asset('images/home/footer-ring-sm.svg') }}" alt="" width="88" height="88" class="absolute -top-[44px] -left-[44px] max-w-none">

    <div class="shell relative flex flex-col pt-12 pb-[27px] md:pt-16 lg:min-h-[380px]">
        <div class="grid gap-x-6 gap-y-8 max-sm:grid-cols-2 sm:grid-cols-3 lg:grid-cols-[460fr_451fr_229fr_200fr] lg:gap-x-0">
            <div class="col-span-2 sm:col-span-3 lg:col-span-1">
                <p class="font-display text-[32px] leading-[48px] font-bold text-cream">MyQKART</p>
                <p class="mt-2 max-w-[300px] text-[16px] leading-[24px]">Mobile accessories and men's lifestyle goods in one store.</p>
            </div>
            @foreach ($columns as $heading => $links)
                <nav aria-label="{{ $heading }}">
                    <h2 class="font-display text-[18px] leading-[23px] font-semibold text-cream">{{ $heading }}</h2>
                    <ul class="mt-3 md:mt-[25px] md:space-y-2 text-[16px] leading-[24px]">
                        @foreach ($links as $label => $category)
                            <li><a href="{{ $category ? route('products.index', ['store' => $store, 'category' => $category]) : '#' }}" class="inline-block hover:text-cream max-md:py-2">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endforeach
            <div class="max-sm:col-span-2">
                <h2 class="font-display text-[18px] leading-[23px] font-semibold text-cream">Contact</h2>
                <ul class="mt-3 md:mt-[25px] md:space-y-2 text-[16px] leading-[24px]">
                    @foreach ($contact as $line)
                        <li class="max-md:py-1">{{ $line }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="mt-auto flex flex-wrap justify-between gap-x-8 gap-y-3 pt-12 text-[14px] leading-[21px] text-faint lg:pt-0">
            <p>© 2026 MyQKART. All rights reserved.</p>
            <nav aria-label="Legal" class="flex">
                <a href="#" class="w-[120px] py-2 hover:text-cream md:py-0">Privacy Policy</a>
                <a href="#" class="w-[63px] py-2 hover:text-cream md:py-0">Terms</a>
                <a href="#" class="w-[62px] py-2 hover:text-cream md:py-0">Refunds</a>
            </nav>
        </div>
    </div>
</footer>
