<?php

use App\Http\Controllers\Api\Admin\AdminAuthController;
use App\Http\Controllers\Api\Admin\AdminController;
use App\Http\Controllers\Api\Admin\AdminPackageController;
use App\Http\Controllers\Api\Admin\AdminProductController;
use App\Http\Controllers\Api\Category\CategoryController;
use App\Http\Controllers\Api\Payment\PaymentController;
use App\Http\Controllers\Api\Product\ProductController;
use App\Http\Controllers\Api\User\FavoriteController;
use App\Http\Controllers\Api\User\UserAuthController;
use App\Http\Controllers\Api\User\UserPackageController;
use App\Http\Controllers\Api\User\UserProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('public')->group(function () {
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{id}', [ProductController::class, 'show']);
});


Route::prefix('admin')->group(function () {
    Route::post('login', [AdminAuthController::class, 'login']);

    Route::middleware("auth:admin-api")->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
        Route::get('me', [AdminAuthController::class, 'me']);

        // Admins management
        Route::get('admins/trashed', [AdminController::class, 'trashed']);
        Route::post('admins/{id}/restore', [AdminController::class, 'restore']);
        Route::delete('admins/{id}/force-delete', [AdminController::class, 'forceDelete']);
        Route::apiResource('admins', AdminController::class);

        // Category management
        Route::get('categories/trashed', [CategoryController::class, 'trashed']);
        Route::post('categories/{id}/restore', [CategoryController::class, 'restore']);
        Route::delete('categories/{id}/force-delete', [CategoryController::class, 'forceDelete']);
        Route::apiResource('categories', CategoryController::class);

        // Product management 
        Route::get('products/trashed', [AdminProductController::class, 'trashed']);
        Route::post('products/{product}/approve', [AdminProductController::class, 'approve']);
        Route::post('products/{product}/reject', [AdminProductController::class, 'reject']);
        Route::delete('products/{product}/force-delete', [AdminProductController::class, 'force']);
        Route::apiResource('products', AdminProductController::class)->only(['index', 'show', 'destroy']);

        // Package managment
        Route::post('packages/{package}/toggle-active', [AdminPackageController::class, 'toggleActive']);
        Route::apiResource('packages', AdminPackageController::class);
    });
});



Route::prefix('user')->group(function () {
    // Auth
    Route::post('register', [UserAuthController::class, 'register']);
    Route::post('resend-otp', [UserAuthController::class, 'resendOtp']);
    Route::post('verify-otp', [UserAuthController::class, 'verifyOtp']);
    Route::post('login', [UserAuthController::class, 'login']);

    // Protected User Routes
    Route::middleware('auth:user-api')->group(function () {
        Route::post('logout', [UserAuthController::class, 'logout']);
        Route::get('profile', [UserAuthController::class, 'profile']);
        // User Products CRUD
        Route::apiResource('products', UserProductController::class);

        // packages 
        Route::get('packages', [UserPackageController::class, 'index']);
        Route::post('checkout', [PaymentController::class, 'checkout']);

        // unlock product
        Route::post('unlock/{product}', [UserProductController::class, 'unlock']);

        Route::get('favorites', [FavoriteController::class, 'index']);
        Route::post('favorites/{product}/toggle', [FavoriteController::class, 'toggle']);
    });
});

Route::get('payment/callback', [PaymentController::class, 'callback']);
Route::post('payment/webhook', [PaymentController::class, 'webhook']);
