<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\Category;

Route::get('/', function () {
    return view('dashboard', [
        'totalProducts' => Product::count(),
        'totalCategories' => Category::count(),
        'latestProducts' => Product::latest()->take(5)->get()
    ]);
});

Route::resource('products', ProductController::class);