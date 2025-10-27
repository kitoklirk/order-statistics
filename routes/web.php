<?php
use App\Http\Controllers\CompletedOrdersController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return 'welcome';
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');


Route::middleware(['auth'])->group(function () {
    Route::get('/Completed', [CompletedOrdersController::class, 'index'])->name('Completed');
    Route::get('/statistics/data', [CompletedOrdersController::class, 'getCompleted'])->name('Completed.data');
});
