<?php

use App\Http\Controllers\DashBoard\Admin\AdminController;
use App\Http\Controllers\DashBoard\Admin\AuthController;
use App\Http\Controllers\DashBoard\Category\CategoryController;
use App\Http\Controllers\DashBoard\Product\ProductController;
use App\Http\Controllers\DashBoard\User\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

    Route::middleware('auth:admin')->group(function () {

        Route::get('/dashboard', function () {
            return view('dashboard.layout.main');
        })->name('admin.dashboard');

        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

        Route::resource('admin', AdminController::class);

        Route::resource('category', CategoryController::class);
        Route::delete('/category/{id}/force-delete', [CategoryController::class, 'forceDelete'])->name('category.forceDelete');
        Route::post('/category/{id}/restore', [CategoryController::class, 'restore'])->name('category.restore');

        Route::resource('user', UserController::class);
        Route::resource('product', ProductController::class);
    });
});
