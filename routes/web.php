<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BorrowerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanTypeController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

// Auth routes
Route::get('/',       [AuthController::class, 'showLogin']);
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('borrowers',  BorrowerController::class);
    Route::resource('loans',      LoanController::class);
    Route::get('payments/installments/{loan}', [PaymentController::class, 'installments'])->name('payments.installments');
    Route::post('payments/bulk',              [PaymentController::class, 'bulkStore'])->name('payments.bulk');
    Route::resource('payments',   PaymentController::class);
    Route::resource('loan-types', LoanTypeController::class)->except(['show']);
});
