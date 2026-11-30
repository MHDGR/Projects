<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoodController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\RestaurantUserController;
use Illuminate\Support\Facades\Route;

Route::post('users', [RestaurantUserController::class, 'store']);
Route::post('login', [AuthController::class, 'login']);
Route::apiResource('foods', FoodController::class)->only(['index', 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('foods', FoodController::class)->except(['index', 'show']);
    Route::apiResource('users', RestaurantUserController::class)->except(['store']);
    Route::apiResource('orders', OrderController::class);
});
