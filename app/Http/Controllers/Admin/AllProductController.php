<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class AllProductController extends Controller
{
    public function showallproduct(Request $request)
    {

        $categories = Category::all();
        $query = Product::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->get();
        return view('admin.product', compact('products', 'categories'));
    }
    public function category($category)
    {
        $categories = Category::all();

        $selectedCategory = Category::where('name', $category)->firstOrFail();

        $products = Product::where('category_id', $selectedCategory->id)->get();

        return view('admin.product', compact(
            'products',
            'categories',
            'selectedCategory'
        ));
    }
    //product detail
    public function showproduct($id)
    {
       
        $products = Product::findOrFail($id);
        return view('admin.productdetail', compact('products'));
    }
}
