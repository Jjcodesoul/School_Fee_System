<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\BalanceController;

// Base Auth Check Group
Route::middleware(['auth'])->group(function () {

    // SHARED DASHBOARD: Admin & Cashier can both land here
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ===================================================
    // 1. ADMIN ONLY MODULE BOUNDARIES
    // ===================================================
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('fees', FeeController::class);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    });

    // ===================================================
    // 2. CASHIER & ADMIN SHARED COUNTER SPACE
    // ===================================================
    Route::middleware(['role:cashier,admin'])->group(function () {
        // Payments Entry Grid Terminal
        Route::get('/payments', [ReportController::class, 'cashierIndex'])->name('payments.index');
        Route::post('/payments/store', [ReportController::class, 'storePayment'])->name('payments.store');
        
        // Ledger Records Checks
        Route::get('/balances', [BalanceController::class, 'index'])->name('balances.index');
        Route::get('/balances/delinquent', [BalanceController::class, 'delinquent'])->name('balances.delinquent');
        
        // Print Output Generation
        Route::get('/payments/{id}/receipt', [ReportController::class, 'generateReceipt'])->name('payments.receipt');
    });
});