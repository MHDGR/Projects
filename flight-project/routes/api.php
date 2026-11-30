<?php

use App\Http\Controllers\AirplaneController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PilotController;
use Illuminate\Support\Facades\Route;

Route::post('pilots', [PilotController::class, 'store']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);

    Route::apiResource('pilots', PilotController::class)
        ->only(['index', 'show', 'update', 'destroy']);

    Route::apiResource('airplanes', AirplaneController::class);
});
