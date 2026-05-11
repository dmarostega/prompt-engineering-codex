<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\BatchExportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

Route::post('logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('onboarding', [OnboardingController::class, 'create'])->name('onboarding.create');
    Route::post('onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    Route::middleware('has_store')->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('products', ProductController::class)->only(['index', 'store', 'update']);
        Route::resource('batches', BatchController::class)->only(['index', 'store']);
        Route::patch('batches/{batch}/sold', [BatchController::class, 'markSold'])->name('batches.sold');
        Route::patch('batches/{batch}/discard', [BatchController::class, 'discard'])->name('batches.discard');
        Route::get('exports/batches.csv', BatchExportController::class)->name('exports.batches');
    });
});
