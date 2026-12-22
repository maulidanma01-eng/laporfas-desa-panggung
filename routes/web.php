<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->dashboardRouteName());
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:warga'])->group(function (): void {
    Route::get('/warga/dashboard', [DashboardController::class, 'warga'])->name('warga.dashboard');
});

Route::middleware(['auth', 'role:rt'])->group(function (): void {
    Route::get('/rt/dashboard', [DashboardController::class, 'rt'])->name('rt.dashboard');
});

Route::middleware(['auth', 'role:kadus'])->group(function (): void {
    Route::get('/kadus/dashboard', [DashboardController::class, 'kadus'])->name('kadus.dashboard');
});

Route::middleware(['auth', 'role:kades'])->group(function (): void {
    Route::get('/kades/dashboard', [DashboardController::class, 'kades'])->name('kades.dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
});
