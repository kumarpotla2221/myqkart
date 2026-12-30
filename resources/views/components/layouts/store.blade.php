@props(['title' => config('app.name'), 'store' => 'mobile'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="description" content="Mobile accessories and men's lifestyle goods, together in one store.">
        <title>{{ $title }}</title>
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="overflow-x-clip bg-cream max-md:pb-[calc(60px+env(safe-area-inset-bottom))] font-sans text-ink antialiased">
        <a href="#main" class="sr-only z-50 rounded-full bg-ink px-5 py-3 text-cream focus:not-sr-only focus:fixed focus:top-3 focus:left-3">Skip to content</a>
        <x-site-header :$store />
        <main id="main">{{ $slot }}</main>
        <x-site-footer :$store />
        <x-bottom-nav />
        <div data-toast role="status" class="invisible fixed bottom-[calc(76px+env(safe-area-inset-bottom))] left-1/2 z-50 flex w-max max-w-[calc(100%-32px)] -translate-x-1/2 items-center gap-4 rounded-[24px] bg-ink px-5 py-3 text-[15px] text-cream opacity-0 shadow-lg transition-all md:bottom-6">
            <span data-toast-text></span>
            <a href="{{ route('cart.index') }}" hidden class="shrink-0 py-1 font-semibold underline underline-offset-4">View cart</a>
        </div>
    </body>
</html>
