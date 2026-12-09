<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/members/{member}/report', [DashboardController::class, 'memberReport'])->name('members.report');
    Route::post('/quick-entry', [DashboardController::class, 'quickEntry'])->name('quick-entry');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
