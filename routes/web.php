<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IphoneModelController;
use App\Http\Controllers\IphoneUnitController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RenterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('iphone-models', IphoneModelController::class)->except(['show']);
Route::resource('iphone-units', IphoneUnitController::class)->except(['show']);
Route::resource('renters', RenterController::class)->except(['show']);
Route::resource('rentals', RentalController::class)->except(['show']);