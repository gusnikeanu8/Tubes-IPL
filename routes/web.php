<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');
    Route::get('/dashboard/hrd', [DashboardController::class, 'show'])
        ->middleware('role:hrd')
        ->name('dashboard.hrd');
    Route::get('/dashboard/keuangan', [DashboardController::class, 'show'])
        ->middleware('role:keuangan')
        ->name('dashboard.keuangan');
    Route::get('/dashboard/pensiunan', [DashboardController::class, 'show'])
        ->middleware('role:pensiunan')
        ->name('dashboard.pensiunan');
});

require __DIR__.'/frontend_preview.php';
