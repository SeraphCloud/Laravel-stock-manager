<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/auth/login', [AuthController::class, 'create'])->name('login');
    Route::post('/auth/login', [AuthController::class, 'store']);

    Route::get('/register', [AuthController::class, 'createRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegister']);
});

Route::post('/auth/logout', [AuthController::class, 'destroy'])->name('logout')->middleware('auth');
