<?php

use App\Http\Controllers\CompletedOrderController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'welcome';
});

Auth::routes();

Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/completed', [CompletedOrderController::class, 'index'])->name('completed');
    Route::get('/statistics/data', [CompletedOrderController::class, 'getCompletedData'])->name('completed.data');
});
