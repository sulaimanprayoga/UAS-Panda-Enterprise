<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('admin.dashboard');
    }

    // Landing page (choose login/register) - matches the provided UI example.
    return view('auth.landing');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // Keep URL for compatibility, but UI stays on login page (panel slides from bottom).
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.forgot');
    Route::post('/forgot-password', [AuthController::class, 'forgot'])->name('password.forgot.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/journal/{type?}', [AdminController::class, 'journal'])->name('admin.journal');

    // Optional (not explicitly required in doc) - placeholders to match side menu in UI example
    Route::get('/update-data', [AdminController::class, 'updateData'])->name('admin.update');
    Route::get('/reset-password', [AdminController::class, 'resetPassword'])->name('admin.resetpassword');
});
