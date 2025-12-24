<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

// ================= AUTH =================
Route::group(['middleware' => 'api', 'prefix' => 'auth'], function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
    Route::post('logout',  [AuthController::class, 'logout'])->middleware('auth:api');
    Route::get('me',       [AuthController::class, 'me'])->middleware('auth:api');
});

// ================= PRODUCT WITH AUTH =================
Route::middleware('auth:api')->group(function () {
    Route::post('products',        [ProductController::class, 'store']);
    Route::put('products/{id}',    [ProductController::class, 'update']);
    Route::patch('products/{id}', [ProductController::class, 'update']);
    Route::delete('products/{id}', [ProductController::class, 'destroy']);
});

// ================= PRODUCT PUBLIC =================
Route::get('products',        [ProductController::class, 'index']);
Route::get('products/{id}',   [ProductController::class, 'show']);
