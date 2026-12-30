<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class LifestyleController extends Controller
{
    public function __invoke(): View
    {
        return view('lifestyle', [
            'categories' => config('lifestyle.categories'),
            'occasions' => config('lifestyle.occasions'),
            'outfits' => config('lifestyle.outfits'),
            'bestSellers' => config('lifestyle.best_sellers'),
            'newArrivals' => config('lifestyle.new_arrivals'),
            'valuePacks' => config('lifestyle.value_packs'),
        ]);
    }
}
