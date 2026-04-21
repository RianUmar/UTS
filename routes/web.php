<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\CustomerController;
use Illuminate\Support\Facades\DashboardController;
use Illuminate\Support\Facades\OrdersController;

Route::prefix('customers')->group(function(){
    Route::get('/',[CustomerController::class, 'index'])->name('customers.index');
    Route::get('/create',[CustomerController::class, 'create'])->name('customers.create');
    Route::get('/{id}',[CustomerController::class, 'show'])->name('customers.show');
    Route::get('/{id}/edit',[CustomerController::class, 'edit'])->name('customers.edit');
    Route::get('/{id}',[CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/{id}', [CustomerController::class, 'destroy'])->name('customers.destroy');
});

Route::prefix('orders')->group(function(){
    Route::get('/',[OrderController::class, 'index'])->name('orders.index');
    Route::get('/create',[OrderController::class, 'create'])->name('orders.create');
    Route::get('/{id}',[OrderController::class, 'show'])->name('orders.show');
    Route::get('/{id}/edit',[OrderController::class, 'edit'])->name('orders.edit');
    Route::get('/{id}',[OrderController::class, 'update'])->name('orders.update');
    Route::delete('/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


