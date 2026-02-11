<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\ServiceController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    
    // Admin Guest Routes
    Route::get('/login', [AuthController::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login']);

    // Admin Protected Routes
    Route::middleware('auth.admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('admin.analytics');
        Route::get('/users', [UserController::class, 'index'])->name('admin.users');
        Route::get('/services', [ServiceController::class, 'index'])->name('admin.services');
        
        Route::resource('/products', ProductController::class)->names('admin.products');
        Route::get('/orders', [OrderController::class, 'index'])->name('admin.orders');
        Route::get('/orders/{id}', [OrderController::class, 'show'])->name('admin.orders.show');
        Route::post('/orders/{id}/confirm-payment', [OrderController::class, 'confirmPayment'])->name('admin.orders.confirm-payment');
        Route::post('/orders/{id}/update-tracking', [OrderController::class, 'updateTracking'])->name('admin.orders.update-tracking');

        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
    });
});
