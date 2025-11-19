<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\AuthCheck;

// --------------------------
// Public Routes (CSRF skipped)
// --------------------------
Route::post('/register', [AuthController::class, 'register'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

Route::post('/login', [AuthController::class, 'login'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Get All Users
Route::get('/users', [AuthController::class, 'allUsers']);

// --------------------------
// Protected Routes (Dashboard)
// --------------------------
Route::middleware([AuthCheck::class])->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
});
