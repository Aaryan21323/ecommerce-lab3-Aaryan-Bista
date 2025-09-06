<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource(name: 'products', controller: ProductController::class);
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

use App\Http\Controllers\DashboardController;

// Dashboard route
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');