<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class RoleController extends Controller
{
    public function role()
    {

        $role = auth()->user()->role;
        $categories = Category::all();

        $products = Product::latest()->take(4)->get();

        return view('admin.productview', compact(
            'role',
            'categories',
            'products'
        ));
    }
}
