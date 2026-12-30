@props(['caption', 'title', 'action' => null, 'href' => '#', 'variant' => 'outline', 'raised' => false])
<div class="flex items-center justify-between gap-4 sm:items-start">
    <div class="pl-[2px]">
        <p class="text-[12px] leading-[15px] uppercase">{{ $caption }}</p>
        <h2 class="mt-1 font-display text-[24px] leading-[1.25] font-bold sm:text-[32px] sm:leading-[40px]">{{ $title }}</h2>
    </div>
    @if ($action)
        <x-button :href="$href" :variant="$variant" :class="($raised ? 'sm:mt-1' : 'sm:mt-4').' xl:-mr-[3px]'">{{ $action }}</x-button>
    @endif
</div>
