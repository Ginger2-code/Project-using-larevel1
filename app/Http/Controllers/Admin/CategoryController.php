<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;

class CategoryController extends Controller
{
    // Show all categories
    public function index()
    {
        $categories = Category::all();

        return view('categories.index', compact('categories'));
    }

    // Show products belonging to one category
    public function show(Category $category)
    {
        $products = $category->products()
            ->where('status', 'active')
            ->get();

        return view('categories.show', compact('category', 'products'));
    }
}