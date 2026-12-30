<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** The cart lives in the session as slug => quantity. */
class CartController extends Controller
{
    private const MAX_QUANTITY = 99;

    public function index(Request $request): View
    {
        $products = Catalog::products();
        $items = collect($request->session()->get('cart', []))
            ->filter(fn (int $quantity, string $slug) => $products->has($slug))
            ->map(fn (int $quantity, string $slug) => $products[$slug] + ['quantity' => $quantity]);

        return view('cart.index', [
            'items' => $items,
            'total' => $items->sum(fn (array $item) => $item['price'] * $item['quantity']),
        ]);
    }

    /** Add one unit of a product. */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'product' => ['required', 'string', Rule::in(Catalog::products()->keys())],
        ]);

        $cart = $request->session()->get('cart', []);
        $cart[$validated['product']] = min(($cart[$validated['product']] ?? 0) + 1, self::MAX_QUANTITY);
        $request->session()->put('cart', $cart);

        return $request->expectsJson()
            ? response()->json(['count' => array_sum($cart)])
            : back();
    }

    /** Set the quantity of a product already in the cart; zero removes it. */
    public function update(Request $request, string $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:'.self::MAX_QUANTITY],
        ]);

        $cart = $request->session()->get('cart', []);
        abort_unless(isset($cart[$product]), 404);
        $cart[$product] = (int) $validated['quantity'];
        $request->session()->put('cart', array_filter($cart));

        return to_route('cart.index');
    }
}
