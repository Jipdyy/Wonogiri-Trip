<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\VacationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::get('/dashboard', function () {
    return view('dashboard.index'); 
})->middleware(['auth', 'role:admin'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('categories', CategoryController::class);
    Route::resource('vacations', VacationController::class);
});

Route::middleware(['auth', 'role:admin,kasir'])->group(function () {
    Route::resource('reservations', ReservationController::class);
});

Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');