<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/** Read access to the products defined in config/storefront.php and config/lifestyle.php. */
class Catalog
{
    /** Store key => config file. */
    public const STORES = ['mobile' => 'storefront', 'lifestyle' => 'lifestyle'];

    /** @return Collection<string, array<string, mixed>> Products keyed by slug, each with its store. */
    public static function products(?string $store = null): Collection
    {
        return collect(self::STORES)
            ->when($store, fn (Collection $stores) => $stores->only($store))
            ->flatMap(fn (string $config, string $key) => array_map(
                fn (array $product) => $product + ['store' => $key],
                config("$config.best_sellers") + config("$config.new_arrivals"),
            ));
    }

    /** @return Collection<string, array<string, mixed>> Every word of the query must match. */
    public static function search(string $query, ?string $store = null, ?string $category = null): Collection
    {
        $words = Str::of($query)->lower()->squish()->explode(' ')->filter();

        return self::products($store)
            ->when($category, fn (Collection $products) => $products->where('category', $category))
            ->filter(function (array $product) use ($words) {
                $text = Str::lower($product['name'].' '.$product['category'].' '.($product['detail'] ?? ''));

                return $words->every(fn (string $word) => Str::contains($text, [$word, Str::singular($word)]));
            });
    }

    /** @return list<string> */
    public static function categories(string $store): array
    {
        return array_column(config(self::STORES[$store].'.categories'), 'name');
    }
}
