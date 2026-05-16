<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentController;
use App\Http\Controllers\FeeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('students.index');
});

Route::resource('students', StudentController::class);

Route::resource('fees', FeeController::class);

Route::resource('payments', PaymentController::class);

use App\Http\Controllers\BalanceController;

Route::get('/balances', [BalanceController::class, 'index'])->name('balances.index');
Route::get('/balances/delinquent', [BalanceController::class, 'delinquent'])->name('balances.delinquent');
Route::get('/balances/paid', [BalanceController::class, 'fully-paid'])->name('balances.paid');

