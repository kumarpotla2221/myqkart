<?php

namespace Tests\Feature;

use App\Support\Catalog;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    /** @return array<string, array{string, string}> */
    public static function stores(): array
    {
        return ['mobile' => ['/', 'storefront'], 'lifestyle' => ['/lifestyle', 'lifestyle']];
    }

    #[DataProvider('stores')]
    public function test_store_page_shows_every_product(string $url, string $config): void
    {
        $response = $this->get($url)->assertOk()->assertSee('<span data-cart-count>0</span>', false);

        foreach (config("$config.best_sellers") + config("$config.new_arrivals") as $product) {
            $response->assertSee($product['name'])->assertSee('₹'.number_format($product['price']));
        }
    }

    #[TestWith(['/'])]
    #[TestWith(['/lifestyle'])]
    public function test_every_image_on_the_page_exists(string $url): void
    {
        preg_match_all('#/(images/[^"\')]+)#', $this->get($url)->getContent(), $matches);

        $this->assertNotEmpty($matches[1]);
        foreach (array_unique($matches[1]) as $path) {
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_stores_link_to_each_other(): void
    {
        $this->get('/')->assertSee('href="'.route('lifestyle').'"', false);
        $this->get('/lifestyle')->assertSee('href="'.route('home').'"', false);
    }

    #[TestWith(['/'])]
    #[TestWith(['/lifestyle'])]
    public function test_store_toggles_open_the_other_store_below_the_hero(string $url): void
    {
        $response = $this->get($url)->assertSee('id="departments"', false);

        foreach (['home', 'lifestyle'] as $route) {
            $link = '<a href="'.route($route).'#departments" data-store-toggle=';
            $response->assertSee($link.'"header"', false)->assertSee($link.'"tabs"', false);
        }
    }

    public function test_product_slugs_are_unique_across_stores(): void
    {
        $this->assertSame([], array_intersect_key(
            config('storefront.best_sellers') + config('storefront.new_arrivals'),
            config('lifestyle.best_sellers') + config('lifestyle.new_arrivals'),
        ));
    }

    public function test_cart_count_is_shared_by_both_stores(): void
    {
        $this->postJson('/cart', ['product' => 'flip-cover'])->assertOk()->assertJson(['count' => 1]);
        $this->postJson('/cart', ['product' => 'polo-t-shirt'])->assertOk()->assertJson(['count' => 2]);

        $this->get('/')->assertSee('<span data-cart-count>2</span>', false);
        $this->get('/lifestyle')->assertSee('<span data-cart-count>2</span>', false);
    }

    public function test_cart_form_works_without_javascript(): void
    {
        $this->from('/lifestyle')->post('/cart', ['product' => 'phone-stand'])->assertRedirect('/lifestyle');
        $this->assertSame(['phone-stand' => 1], session('cart'));
    }

    public function test_unknown_products_are_rejected(): void
    {
        $this->postJson('/cart', ['product' => 'nope'])->assertUnprocessable();
    }

    public function test_search_finds_products_in_both_stores(): void
    {
        $this->get('/products?q=charger')->assertOk()->assertSee('Wireless charger')->assertDontSee('Flip cover');
        $this->get('/products?q=SHIRTS')->assertSee('Formal shirt')->assertSee('Polo T-shirt');
        $this->get('/products?q=zzz')->assertSee('Nothing here yet');
        $this->get('/products?q='.urlencode('<script>x'))->assertOk()->assertDontSee('<script>x', false);
    }

    public function test_every_category_link_opens_a_filtered_list(): void
    {
        foreach (Catalog::STORES as $store => $config) {
            foreach (Catalog::categories($store) as $category) {
                $response = $this->get(route('products.index', compact('store', 'category')))->assertOk();
                $expected = Catalog::products($store)->where('category', $category);
                $this->assertSame($expected->keys()->all(), $response->viewData('products')->keys()->all());
            }
        }

        $this->get('/products?store=nope&category=nope')->assertOk()->assertViewHas('store', null);
    }

    public function test_cart_page_lists_items_and_updates_quantities(): void
    {
        $this->get('/cart')->assertOk()->assertSee('Your cart is empty');

        $this->post('/cart', ['product' => 'flip-cover']);
        $this->patch('/cart/flip-cover', ['quantity' => 3])->assertRedirect('/cart');
        $this->get('/cart')->assertSee('Flip cover')->assertViewHas('total', 1197)->assertSee('₹1,197');

        $this->patch('/cart/flip-cover', ['quantity' => -1])->assertSessionHasErrors('quantity');
        $this->patch('/cart/phone-stand', ['quantity' => 1])->assertNotFound();

        $this->patch('/cart/flip-cover', ['quantity' => 0]);
        $this->get('/cart')->assertSee('Your cart is empty');
    }

    public function test_links_use_https_behind_a_tls_terminating_proxy(): void
    {
        $this->get('/products', ['X-Forwarded-Proto' => 'https'])
            ->assertOk()
            ->assertSee('action="https://', false)
            ->assertDontSee('action="http://', false);
    }
}
