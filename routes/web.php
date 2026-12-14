<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MonthlyReportController;
use App\Http\Controllers\DailyMealController;
use App\Http\Controllers\BazarController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AdminModuleController;
use App\Http\Controllers\FinancialModuleController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/monthly-reports', [MonthlyReportController::class, 'index'])->name('monthly-reports');
    Route::get('/daily-meals', [DailyMealController::class, 'index'])->name('daily-meals');
    Route::get('/bazars', [BazarController::class, 'index'])->name('bazars');
    Route::post('/bazars', [BazarController::class, 'store'])->name('bazars.store');
    Route::get('/bazars/{bazar}/edit', [BazarController::class, 'edit'])->name('bazars.edit');
    Route::put('/bazars/{bazar}', [BazarController::class, 'update'])->name('bazars.update');
    Route::delete('/bazars/{bazar}', [BazarController::class, 'destroy'])->name('bazars.destroy');
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
    Route::put('/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::get('/members/{member}/report', [MemberController::class, 'report'])->name('members.report');
    Route::post('/daily-meals', [DailyMealController::class, 'store'])->name('daily-meals.store');
    Route::delete('/daily-meals/member/{member}/date', [DailyMealController::class, 'destroyMember'])->name('daily-meals.member.destroy');
    Route::put('/daily-meals/{meal}', [DailyMealController::class, 'update'])->name('daily-meals.update');
    Route::delete('/daily-meals/{meal}', [DailyMealController::class, 'destroy'])->name('daily-meals.destroy');
    Route::post('/quick-entry', [DashboardController::class, 'quickEntry'])->name('quick-entry');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::middleware('role:member')->group(function () {
        Route::get('/member-dashboard', [MemberDashboardController::class, 'index'])->name('member-dashboard');
    });
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/admin/users', [UserManagementController::class, 'index'])->name('admin.users');
        Route::post('/admin/users', [UserManagementController::class, 'store'])->name('admin.users.store');
        Route::patch('/admin/users/{user}', [UserManagementController::class, 'update'])->name('admin.users.update');
        Route::patch('/admin/users/{user}/toggle', [UserManagementController::class, 'toggle'])->name('admin.users.toggle');
        Route::patch('/admin/users/{user}/password', [UserManagementController::class, 'resetPassword'])->name('admin.users.password');
        Route::delete('/admin/users/{user}', [UserManagementController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/admin/roles', [AdminModuleController::class, 'roles'])->name('admin.roles');
        Route::patch('/admin/roles/{user}', [AdminModuleController::class, 'updateRole'])->name('admin.roles.update');
        Route::get('/admin/activity-logs', [AdminModuleController::class, 'logs'])->name('admin.logs');
        Route::get('/admin/settings', [AdminModuleController::class, 'settings'])->name('admin.settings');
        Route::post('/admin/settings', [AdminModuleController::class, 'updateSettings'])->name('admin.settings.update');
    });
    Route::middleware('role:super_admin,manager')->group(function () {
        Route::post('/admin/notices', [AdminModuleController::class, 'storeNotice'])->name('admin.notices.store');
        Route::patch('/admin/notices/{notice}', [AdminModuleController::class, 'updateNotice'])->name('admin.notices.update');
        Route::delete('/admin/notices/{notice}', [AdminModuleController::class, 'destroyNotice'])->name('admin.notices.destroy');
        Route::get('/financial-management', [FinancialModuleController::class, 'index'])->name('financial.index');
        Route::post('/financial-management/bua', [FinancialModuleController::class, 'storeBua'])->name('financial.bua.store');
        Route::post('/financial-management/expenses', [FinancialModuleController::class, 'storeExpense'])->name('financial.expenses.store');
        Route::post('/financial-management/due', [FinancialModuleController::class, 'storeDue'])->name('financial.due.store');
        Route::get('/meal-schedule', [ScheduleController::class, 'index'])->name('meal-schedule');
        Route::post('/meal-schedule', [ScheduleController::class, 'store'])->name('meal-schedule.store');
        Route::delete('/meal-schedule/{schedule}', [ScheduleController::class, 'destroy'])->name('meal-schedule.destroy');
    });
    Route::get('/admin/messages', [AdminModuleController::class, 'messages'])->name('admin.messages');
    Route::get('/admin/notices', [AdminModuleController::class, 'notices'])->name('admin.notices');
});
