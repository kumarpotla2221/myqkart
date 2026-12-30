<?php

/*
 * Storefront content for the home page. Move this to database models once the
 * catalogue is managed from an admin area. Image paths are
 * relative to public/images. See config/lifestyle.php for the Lifestyle store.
 */
return [
    'categories' => [
        ['name' => 'Cases & Pouches', 'detail' => 'Covers, flips, pouches', 'image' => 'home/category-cases.webp'],
        ['name' => 'Screen Guards', 'detail' => 'Tempered glass, films', 'image' => 'home/category-screen-guards.webp'],
        ['name' => 'Chargers', 'detail' => 'Adapters and cables', 'image' => 'home/category-chargers.webp'],
        ['name' => 'Audio', 'detail' => 'Earbuds and headphones', 'image' => 'home/category-audio.webp'],
        ['name' => 'Power Banks', 'detail' => 'Charging on the go', 'image' => 'home/category-power-banks.webp'],
    ],

    // "crop" positions logos that do not simply cover their card.
    'brands' => [
        ['name' => 'Samsung', 'image' => 'home/brand-samsung.webp', 'background' => '#d9d9d9', 'crop' => null],
        ['name' => 'Vivo', 'image' => 'home/brand-vivo.webp', 'background' => '#415fff', 'crop' => 'left:-0.33%;top:26.02%;width:100.5%;height:48.18%'],
        ['name' => 'iQOO', 'image' => 'home/brand-iqoo.webp', 'background' => '#000000', 'crop' => 'left:10.2%;top:12.24%;width:79.27%;height:75.72%'],
        ['name' => 'OnePlus', 'image' => 'home/brand-oneplus.webp', 'background' => '#f62415', 'crop' => 'left:19.29%;top:22.67%;width:61.65%;height:55.18%'],
        ['name' => 'Xiaomi', 'image' => 'home/brand-xiaomi.webp', 'background' => '#d9d9d9', 'crop' => null],
        ['name' => 'realme', 'image' => 'home/brand-realme.webp', 'background' => '#d9d9d9', 'crop' => null],
    ],

    'iphone' => [
        ['name' => 'iPhone cases', 'category' => 'Cases & Pouches', 'detail' => 'Clear, silicone, leather-look and rugged styles', 'image' => 'home/iphone-cases.webp'],
        ['name' => 'Screen protection', 'category' => 'Screen Guards', 'detail' => 'Tempered glass and camera lens guards', 'image' => 'home/iphone-screen.webp'],
        ['name' => 'Power and cables', 'category' => 'Chargers', 'detail' => 'Adapters, cables and wireless chargers', 'image' => 'home/iphone-power.webp'],
    ],

    // Keyed by slug; prices are in whole rupees.
    'best_sellers' => [
        'protective-back-cover' => ['name' => 'Protective back cover', 'category' => 'Cases & Pouches', 'detail' => 'Select your phone model', 'price' => 499, 'stars' => 5, 'rating' => '4.6', 'reviews' => 214, 'image' => 'home/product-back-cover.webp'],
        'tempered-glass-screen-guard' => ['name' => 'Tempered glass screen guard', 'category' => 'Screen Guards', 'detail' => 'Select your phone model', 'price' => 299, 'stars' => 4, 'rating' => '4.3', 'reviews' => 187, 'image' => 'home/product-tempered-glass.webp'],
        'fast-charger-with-cable' => ['name' => 'Fast charger with cable', 'category' => 'Chargers', 'detail' => 'Choose wattage and connector', 'price' => 899, 'stars' => 4, 'rating' => '4.4', 'reviews' => 156, 'image' => 'home/product-fast-charger.webp'],
    ],

    'new_arrivals' => [
        'flip-cover' => ['name' => 'Flip cover', 'category' => 'Cases & Pouches', 'price' => 399, 'stars' => 4, 'rating' => '4.1', 'reviews' => 98, 'image' => 'home/product-flip-cover.webp'],
        'braided-type-c-cable' => ['name' => 'Braided Type-C cable', 'category' => 'Chargers', 'price' => 249, 'stars' => 5, 'rating' => '4.5', 'reviews' => 172, 'image' => 'home/product-type-c-cable.webp'],
        'wireless-earbuds' => ['name' => 'Wireless earbuds', 'category' => 'Audio', 'price' => 1499, 'stars' => 4, 'rating' => '4.0', 'reviews' => 243, 'image' => 'home/product-earbuds.webp'],
        'car-phone-holder' => ['name' => 'Car phone holder', 'category' => 'Stands & Holders', 'price' => 349, 'stars' => 4, 'rating' => '3.9', 'reviews' => 76, 'image' => 'home/product-car-holder.webp'],
        'wireless-charger' => ['name' => 'Wireless charger', 'category' => 'Chargers', 'price' => 999, 'stars' => 4, 'rating' => '4.2', 'reviews' => 131, 'image' => 'home/product-wireless-charger.webp'],
        'camera-lens-protector' => ['name' => 'Camera lens protector', 'category' => 'Screen Guards', 'price' => 199, 'stars' => 4, 'rating' => '4.0', 'reviews' => 84, 'image' => 'home/product-lens-protector.webp'],
        'bluetooth-speaker' => ['name' => 'Bluetooth speaker', 'category' => 'Audio', 'price' => 1299, 'stars' => 5, 'rating' => '4.5', 'reviews' => 205, 'image' => 'home/product-speaker.webp'],
        'phone-stand' => ['name' => 'Phone stand', 'category' => 'Stands & Holders', 'price' => 299, 'stars' => 4, 'rating' => '4.3', 'reviews' => 117, 'image' => 'home/product-phone-stand.webp'],
    ],
];
