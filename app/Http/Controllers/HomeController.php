<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use App\Models\ServicePackage;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredProducts = Product::query()
            ->with('category')
            ->active()
            ->latest()
            ->limit(6)
            ->get();

        $servicePackages = ServicePackage::query()
            ->active()
            ->orderBy('price')
            ->get();

        $reviews = Review::query()
            ->with(['user:id,name', 'product:id,name'])
            ->approved()
            ->latest()
            ->limit(8)
            ->get();

        return view('public.home', [
            'featuredProducts' => $featuredProducts,
            'servicePackages' => $servicePackages,
            'reviews' => $reviews,
        ]);
    }
}
