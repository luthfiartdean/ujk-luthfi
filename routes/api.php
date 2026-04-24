<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LaundryOrderController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC AUTH ROUTES =====
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// ===== PROTECTED ROUTES (harus auth:api) =====
Route::middleware('auth:api')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    
    // Laundry Orders CRUD
    Route::get('/laundry-orders', [LaundryOrderController::class, 'index']);
    Route::post('/laundry-orders', [LaundryOrderController::class, 'store']);
    Route::get('/laundry-orders/{id}', [LaundryOrderController::class, 'show']);
    Route::put('/laundry-orders/{id}', [LaundryOrderController::class, 'update']);
    Route::delete('/laundry-orders/{id}', [LaundryOrderController::class, 'destroy']);
});