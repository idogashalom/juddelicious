<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\TrackingController;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/menu', [PageController::class, 'menu'])->name('menu');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'sendContactForm'])->name('contact.send');
Route::get('/events', [EventController::class, 'index'])->name('events');
Route::get('/menu/{id}', [PageController::class, 'productDetails'])->name('product-details');
Route::get('/track/{code}', [TrackingController::class, 'track'])->name('order.track');
Route::get('/api/order/{code}/location', [TrackingController::class, 'getLocation']);

/*
|--------------------------------------------------------------------------
| Shopping Cart Routes (Session based)
|--------------------------------------------------------------------------
*/
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');

/*
|--------------------------------------------------------------------------
| Load Authentication Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';

/*
|--------------------------------------------------------------------------
| User Protected Routes (Dashboard, Checkout, Payment)
|--------------------------------------------------------------------------
*/
Route::middleware('auth.user')->group(function () {
    // User Dashboard
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/orders', [UserDashboardController::class, 'orders'])->name('dashboard.orders');
        Route::get('/profile', [UserDashboardController::class, 'profile'])->name('dashboard.profile');
        Route::post('/profile', [UserDashboardController::class, 'profileUpdate'])->name('dashboard.profile.update');
    });

    // Checkout & Payment
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment');
    Route::post('/payment/process', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/success', [PageController::class, 'success'])->name('success');
});
