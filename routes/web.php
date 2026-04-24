<?php

use App\Http\Controllers\Web\AuthPageController;
use App\Http\Controllers\Web\LaundryPageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/login'));

// ===== PUBLIC ROUTES =====
Route::get('/register', [AuthPageController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthPageController::class, 'doRegister']);
Route::get('/login', [AuthPageController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthPageController::class, 'doLogin']);

// ===== PROTECTED ROUTES (harus sudah login) =====
Route::middleware(['jwt.session', 'auth.session'])->group(function () {
    Route::post('/logout', [AuthPageController::class, 'logout'])->name('logout');
    
    Route::get('/laundry-orders', [LaundryPageController::class, 'index']);
    Route::post('/laundry-orders', [LaundryPageController::class, 'store']);
    Route::post('/laundry-orders/{id}/update', [LaundryPageController::class, 'update']);
    Route::post('/laundry-orders/{id}/delete', [LaundryPageController::class, 'destroy']);
});