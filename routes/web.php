<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
Route::resource('orders', OrderController::class);
