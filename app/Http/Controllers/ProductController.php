<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->string('q')->squish()->limit(100, '')->toString();
        $store = $request->string('store')->toString();
        $store = isset(Catalog::STORES[$store]) ? $store : null;
        $categories = $store ? Catalog::categories($store) : [];
        $category = $request->string('category')->toString();
        $category = in_array($category, $categories, true) ? $category : null;

        return view('products.index', [
            'query' => $query,
            'store' => $store,
            'category' => $category,
            'categories' => $categories,
            'products' => Catalog::search($query, $store, $category),
        ]);
    }
}
