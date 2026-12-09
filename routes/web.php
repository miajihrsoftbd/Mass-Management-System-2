<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/quick-entry', [DashboardController::class, 'quickEntry'])->name('quick-entry');
