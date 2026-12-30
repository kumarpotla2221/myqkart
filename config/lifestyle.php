<?php

/*
 * Content for the Men's Lifestyle store. Image paths are relative to
 * public/images. Product slugs must not repeat those in config/storefront.php.
 */
return [
    'categories' => [
        ['name' => 'T-Shirts', 'detail' => 'Polo, round neck', 'image' => 'lifestyle/category-t-shirts.webp'],
        ['name' => 'Shirts', 'detail' => 'Casual and formal', 'image' => 'lifestyle/category-shirts.webp'],
        ['name' => 'Trousers', 'detail' => 'Jeans, chinos, formal', 'image' => 'lifestyle/category-trousers.webp'],
        ['name' => 'Footwear', 'detail' => 'Sneakers to formals', 'image' => 'lifestyle/category-footwear.webp'],
        ['name' => 'Innerwear', 'detail' => 'Vests, briefs, trunks', 'image' => 'lifestyle/category-innerwear.webp'],
        ['name' => 'Accessories', 'detail' => 'Belts, wallets, more', 'image' => 'lifestyle/category-accessories.webp'],
    ],

    'occasions' => [
        ['name' => 'Office', 'image' => 'lifestyle/occasion-office.webp'],
        ['name' => 'Casual', 'image' => 'lifestyle/occasion-casual.webp'],
        ['name' => 'Festive', 'image' => 'lifestyle/occasion-festive.webp'],
        ['name' => 'Active', 'image' => 'lifestyle/occasion-active.webp'],
        ['name' => 'Travel', 'image' => 'lifestyle/occasion-travel.webp'],
        ['name' => 'Lounge', 'image' => 'lifestyle/occasion-lounge.webp'],
    ],

    'outfits' => [
        ['name' => 'Smart casual', 'detail' => 'Polo, chinos and clean sneakers', 'image' => 'lifestyle/edit-smart-casual.webp'],
        ['name' => 'Work ready', 'detail' => 'Formal shirt, trousers and belt', 'image' => 'lifestyle/edit-work-ready.webp'],
        ['name' => 'Weekend', 'detail' => 'Graphic tee, jeans and casual shoes', 'image' => 'lifestyle/edit-weekend.webp'],
    ],

    'best_sellers' => [
        'cotton-round-neck-t-shirt' => ['name' => 'Cotton round neck T-shirt', 'category' => 'T-Shirts', 'detail' => 'Choose size and colour', 'price' => 599, 'stars' => 4, 'rating' => '4.3', 'reviews' => 164, 'image' => 'lifestyle/product-round-neck.webp'],
        'casual-button-down-shirt' => ['name' => 'Casual button-down shirt', 'category' => 'Shirts', 'detail' => 'Choose size and colour', 'price' => 999, 'stars' => 4, 'rating' => '4.4', 'reviews' => 121, 'image' => 'lifestyle/product-casual-shirt.webp'],
        'everyday-sneakers' => ['name' => 'Everyday sneakers', 'category' => 'Footwear', 'detail' => 'Choose size', 'price' => 1799, 'stars' => 5, 'rating' => '4.6', 'reviews' => 208, 'image' => 'lifestyle/product-sneakers.webp'],
    ],

    'new_arrivals' => [
        'polo-t-shirt' => ['name' => 'Polo T-shirt', 'category' => 'T-Shirts', 'price' => 699, 'stars' => 4, 'rating' => '4.2', 'reviews' => 96, 'image' => 'lifestyle/product-polo.webp'],
        'formal-shirt' => ['name' => 'Formal shirt', 'category' => 'Shirts', 'price' => 1099, 'stars' => 4, 'rating' => '4.1', 'reviews' => 73, 'image' => 'lifestyle/product-formal-shirt.webp'],
        'slim-fit-jeans' => ['name' => 'Slim fit jeans', 'category' => 'Trousers', 'price' => 1499, 'stars' => 4, 'rating' => '4.3', 'reviews' => 142, 'image' => 'lifestyle/product-jeans.webp'],
        'cotton-trunks' => ['name' => 'Cotton trunks', 'category' => 'Innerwear', 'price' => 349, 'stars' => 5, 'rating' => '4.5', 'reviews' => 187, 'image' => 'lifestyle/product-trunks.webp'],
        'leather-look-belt' => ['name' => 'Leather-look belt', 'category' => 'Accessories', 'price' => 449, 'stars' => 4, 'rating' => '4.0', 'reviews' => 58, 'image' => 'lifestyle/product-belt.webp'],
        'slip-on-shoes' => ['name' => 'Slip-on shoes', 'category' => 'Footwear', 'price' => 1299, 'stars' => 4, 'rating' => '4.2', 'reviews' => 109, 'image' => 'lifestyle/product-slip-ons.webp'],
        'casual-chinos' => ['name' => 'Casual chinos', 'category' => 'Trousers', 'price' => 1199, 'stars' => 4, 'rating' => '4.1', 'reviews' => 64, 'image' => 'lifestyle/product-chinos.webp'],
        'leather-look-wallet' => ['name' => 'Leather-look wallet', 'category' => 'Accessories', 'price' => 399, 'stars' => 4, 'rating' => '4.3', 'reviews' => 91, 'image' => 'lifestyle/product-wallet.webp'],
    ],

    'value_packs' => [
        ['name' => 'T-shirt packs', 'detail' => 'Mix sizes and colours in one order.'],
        ['name' => 'Innerwear multipacks', 'detail' => 'Daily essentials, bought together.'],
        ['name' => 'Complete the look', 'detail' => 'Shirt, trousers and belt as a set.'],
    ],
];
