<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
Route::get('/customize', function () {
    return view('products');
})->name('customize');
Route::get('/gallery', [ProductController::class, 'index'])->name('gallery');
Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
Route::post('/contact', function () {
    request()->validate([
        'name' => ['required', 'string', 'max:120'],
        'phone' => ['required', 'string', 'max:30'],
        'email' => ['nullable', 'email', 'max:160'],
        'service' => ['required', 'string', 'max:80'],
        'budget' => ['nullable', 'string', 'max:80'],
        'message' => ['nullable', 'string', 'max:1000'],
    ]);

    return back()->with('success', 'Thanks! We received your message and will reply within 24 hours.');
})->name('contact.send');
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/newsletter', function (\Illuminate\Http\Request $request) {
    $request->validate(['email' => 'required|email']);
    // Add to mailing list logic here
    return back()->with('success', 'Subscribed! Check your email for your 10% off code. 🎉');
})->name('newsletter.subscribe');
