<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // showProducts
    public function showProducts()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }
    // showDashboard
    function showDashboard()
    {

        // return view('admin.dashboard');
        // $totalCustomers = User::count();
        $totalProducts = Product::count();

        return view('admin.dashboard', compact('totalProducts'));
    }
    // deletefunction
    function deleteProduct($id)
    {
        // Product::find($id)->delete();
        // return redirect('/admin/products');
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->back()->with(
            'success',
            'Product deleted successfully.'
        );
    }

    function editProduct($id)
    {
        $product = Product::find($id);
        return view('admin.products.edit', compact('product'));
    }
    function showAddProduct()
    {
        return view('admin.productadd');
    }
    // savefunction
    public function storeProduct(Request $request)
    {
        // DD($request->all());
        // Product::create([
        //     'name' => $request->input('name'),
        //     'description' => $request->input('description'),
        //     'price' => $request->input('price'),
        //     'stock' => $request->input('stock'),
        //     'image' => $request->file('image'),
        //     'category' => $request->input('category'),
        //     'status' => $request->input('status'),
        // ]);
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
        ]);
        // DD($validatedData);

        Product::create($validatedData);

        return redirect()->route('admin.products')->with('success', 'Product created successfully.');
    }
    // EditFunction
    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'category' => 'nullable|string|max:255',
            'status' => 'nullable|in:active,inactive',
        ]);

        $product->update($validatedData);

        return redirect()
            ->route('admin.products')
            ->with('success', 'Product updated successfully.');
    }
    public function showProductview()
    {
        return view('admin.productview');
    }
}
