<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;

class ProductViewController extends Controller
{
    public function index()
    {

        // Get all active products
        $products = Product::where('status', 'active')
            ->latest()
            ->take(5)
            ->get();

        // Get unique categories
        $categories = Product::where('status', 'active')
            ->select('category')
            ->distinct()
            ->get();

        // Get newest 4 products
        $newArrivals = Product::where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        // return view('view.admin.productview', compact(
        //     'products',
        //     'categories',
        //     'newArrivals'
        // ));

    }

}