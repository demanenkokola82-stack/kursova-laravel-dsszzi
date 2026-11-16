<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CabinetController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

/* ---------- Публічні сторінки (гість) ---------- */
Route::get('/', HomeController::class)->name('home');
Route::get('/items', [ItemController::class, 'index'])->name('items.index');
Route::get('/items/{item}', [ItemController::class, 'show'])->name('items.show');

/* ---------- Реєстрація та вхід (лише для гостей) ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

/* ---------- Авторизований користувач ---------- */
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/cabinet', CabinetController::class)->name('cabinet');
    Route::post('/items/{item}/applications', [ApplicationController::class, 'store'])->name('applications.store');
    Route::delete('/applications/{application}', [ApplicationController::class, 'destroy'])->name('applications.destroy');
});

/* ---------- Адміністративна панель ---------- */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', Admin\DashboardController::class)->name('dashboard');
    Route::resource('items', Admin\ItemController::class);
    Route::patch('/items/{item}/status', [Admin\ItemController::class, 'updateStatus'])->name('items.status');
    Route::get('/items/{item}/applications', Admin\ItemApplicationController::class)->name('items.applications');
    Route::get('/statistics', Admin\StatisticsController::class)->name('statistics');
});
