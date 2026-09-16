<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\AllProductController;
use App\Http\Controllers\Admin\ProductViewController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\CategoryController;

// Route::get('/', function () {
//     return view('welcome');
// });


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
// add delete update route
Route::delete('/delete-product/{id}', [ProductController::class, 'deleteProduct'])->name('delete-product');
Route::put('/product/update/{id}', [ProductController::class, 'updateProduct'])->name('product.update');
Route::get('/create-product', [ProductController::class, 'showAddProduct'])->name('create-product');
Route::post('/store-product', [ProductController::class, 'storeProduct'])->name('product.store');
// Productview
/*Route::get('/productview', [ProductController::class, 'showProductview'])->name('productview');*/
Route::get('/', [RoleController::class, 'role'])
    ->middleware('auth')
    ->name('productview');

// Dashboard
/*
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [ProductController::class, 'showProducts'])
        ->name('products');
    Route::get('/dashboard', [ProductController::class, 'showDashboard'])
        ->name('dashboard');
});*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware('admin')
    ->group(function () {

        Route::get('/products', [ProductController::class, 'showProducts'])
            ->name('products');

        Route::get('/dashboard', [ProductController::class, 'showDashboard'])
            ->name('dashboard');

    });
// Categories
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/categories/{category}', [CategoryController::class, 'show'])
    ->name('categories.show');
//test 
/*
Route::get('/test', [RoleController::class, 'role']);
Route::get('/test2', [ProductViewController::class, 'index']);
*/

// allproduct
Route::get('/showallproduct', [AllProductController::class, 'showallproduct'])
    ->name('products.all');

Route::get('/products/category/{category}', [AllProductController::class, 'category'])
    ->name('products.category');
//product detail 
Route::get('/product/{id}', [AllProductController::class, 'showproduct'])
    ->name('product.detail');