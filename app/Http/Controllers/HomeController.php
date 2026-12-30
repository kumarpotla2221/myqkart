<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'categories' => config('storefront.categories'),
            'brands' => config('storefront.brands'),
            'iphoneFeatures' => config('storefront.iphone'),
            'bestSellers' => config('storefront.best_sellers'),
            'newArrivals' => config('storefront.new_arrivals'),
        ]);
    }
}
