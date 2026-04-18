<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\Admin\AdminCategoryController;
use App\Http\Controllers\Api\Admin\AdminProductController;
use App\Http\Controllers\Api\Admin\AdminOrderController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\Admin\Auth\LoginController;

// Auth Endpoints
Route::post('/admin/login', [LoginController::class, 'login']);
Route::post('/admin/logout', [LoginController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/admin/user', [LoginController::class, 'user'])->middleware('auth:sanctum');

// Public Endpoints
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::post('/orders', [OrderController::class, 'store']);

// Admin Endpoints
Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
    Route::apiResource('categories', AdminCategoryController::class);
    Route::apiResource('products', AdminProductController::class);
    Route::apiResource('orders', AdminOrderController::class)->only(['index', 'show', 'update', 'destroy']);
});
