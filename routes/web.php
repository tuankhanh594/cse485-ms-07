<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

Route::prefix('admin')->name('admin.')->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // 2. Flash Demo Route
    Route::get('/flash-demo', function () {
        return redirect()->route('admin.dashboard')->with('success', 'Layout OK — san sang Migration');
    });

    // 3. Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', function() { return view('admin.categories.create'); })->name('categories.create');

    // 4. Products
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', function() { return view('admin.products.create'); })->name('products.create');
    
    // 5. About
    Route::get('/about', function () { return view('admin.about'); })->name('about');
});