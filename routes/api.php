<?php

use App\Http\Controllers\Api\Admin\AdminAuthController;
use App\Http\Controllers\Api\Admin\AdminController;
use App\Http\Controllers\Api\Category\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\User\UserAuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::prefix('admin')->group(function () {
    Route::post('login', [AdminAuthController::class, 'login']);

    Route::middleware("auth:admin-api")->group(function () {
        Route::post('logout', [AdminAuthController::class, 'logout']);
        Route::get('me', [AdminAuthController::class, 'me']);
        // admins management
        Route::get('admins/trashed', [AdminController::class, 'trashed']);
        Route::post('admins/{id}/restore', [AdminController::class, 'restore']);
        Route::delete('admins/{id}/force-delete', [AdminController::class, 'forceDelete']);
        Route::apiResource('admins', AdminController::class);
        // category management
        Route::get('categories/trashed', [CategoryController::class, 'trashed']);
        Route::post('categories/{id}/restore', [CategoryController::class, 'restore']);
        Route::delete('categories/{id}/force-delete', [CategoryController::class, 'forceDelete']);
        Route::apiResource('categories', CategoryController::class);
    });
});

Route::prefix('user')->group(function () {
    Route::post('register', [UserAuthController::class, 'register']);
    Route::post('resend-otp', [UserAuthController::class, 'resendOtp']);
    Route::post('verify-otp', [UserAuthController::class, 'verifyOtp']);
    Route::post('login', [UserAuthController::class, 'login']);

    Route::middleware('auth:user-api')->group(function () {
        Route::post('logout', [UserAuthController::class, 'logout']);
    });
});
