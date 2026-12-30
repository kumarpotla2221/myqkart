{{-- Hero --}}
<section data-hero class="shell">
    <div class="relative isolate flex min-h-[400px] sm:min-h-[520px] items-end overflow-hidden rounded-[24px] sm:rounded-[31px] bg-mist p-6 sm:p-[50px] lg:h-[614px] lg:items-start lg:pt-[183px]">
        <img src="{{ asset('images/home/hero.webp') }}" alt="Three friends taking a selfie with phone accessories" width="2680" height="1394" fetchpriority="high"
            class="absolute inset-0 -z-10 size-full object-cover object-[70%_center] lg:object-center">
        <div class="absolute inset-0 -z-10 bg-ink/60 lg:bg-transparent lg:bg-[linear-gradient(90deg,rgba(51,50,50,.85)_0%,rgba(51,50,50,.65)_35%,rgba(51,50,50,0)_62%)]"></div>
        <div class="text-cream">
            <h1 class="font-display text-[36px] leading-none font-bold sm:text-[64px] sm:leading-[64px]">Gear your phone.<br><span class="text-brand">Style</span> yourself.</h1>
            <p class="mt-4 text-[16px] leading-[22px] sm:mt-6 lg:leading-[19px] lg:mt-[28px]">Mobile accessories and men's lifestyle goods, together in one store.</p>
            <div class="mt-6 flex flex-wrap items-start gap-3 sm:mt-8 sm:gap-4">
                <x-button href="#best-sellers">Shop Now</x-button>
                <x-button :href="route('lifestyle').'#the-edit'" variant="outline-light">See Pairings</x-button>
            </div>
        </div>
    </div>
</section>
