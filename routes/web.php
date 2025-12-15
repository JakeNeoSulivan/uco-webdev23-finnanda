<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', function() {
    $categories = \App\Models\Category::withCount('products')->get();
    $featuredProducts = \App\Models\Product::with('category')->latest()->take(6)->get();
    return view('welcome', compact('categories', 'featuredProducts'));
})->name('home');

Route::controller(ProductController::class)
    ->prefix('products')
    ->name('products.')
    ->group(function() {
        Route::get('/', 'index')->name('index');
        Route::get('/create', 'create')->name('create');
        Route::post('/store', 'store')->name('store');
        Route::get('/show/{id}', 'show')->name('show');
        Route::get('/edit/{id}', 'edit')->name('edit');
        Route::post('/update/{id}', 'update')->name('update');
    });
Auth::routes();

Route::get('/dashboard', [App\Http\Controllers\HomeController::class, 'index'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::controller(CartController::class)
        ->prefix('cart')
        ->name('cart.')
        ->group(function() {
            Route::get('/', 'index')->name('index');
            Route::post('/add/{productId}', 'add')->name('add');
            Route::post('/update/{itemId}', 'update')->name('update');
            Route::post('/remove/{itemId}', 'remove')->name('remove');
        });

    Route::controller(CheckoutController::class)
        ->prefix('checkout')
        ->name('checkout.')
        ->group(function() {
            Route::get('/', 'index')->name('index');
            Route::post('/process', 'process')->name('process');
        });

    Route::controller(OrderController::class)
        ->prefix('orders')
        ->name('orders.')
        ->group(function() {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'show')->name('show');
        });
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
});
