<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// 1. Головна сторінка
Route::get('/', [SiteController::class, 'index'])->name('home');

// 2. Відправка форми запису
Route::post('/appointment', [SiteController::class, 'storeAppointment'])->name('appointment.store');

// --- ГРУПА ЗАХИЩЕНИХ МАРШРУТІВ ДЛЯ АДМІНІСТРАТОРА ---
Route::middleware(['auth'])->group(function () {
    // Головна сторінка адмінки
    Route::get('/admin', [SiteController::class, 'admin'])->name('admin');
    
    // Управління портфоліо
    Route::post('/admin/portfolio', [SiteController::class, 'storePortfolio'])->name('portfolio.store');
    Route::delete('/admin/portfolio/{id}', [SiteController::class, 'destroyPortfolio'])->name('portfolio.destroy');
    
    // Оновлення статусу заявки
    Route::patch('/admin/appointment/{id}', [SiteController::class, 'updateAppointmentStatus'])->name('appointment.update');

    // Управління майстрами (НОВЕ)
    Route::post('/admin/master', [SiteController::class, 'storeMaster'])->name('master.store');
    Route::delete('/admin/master/{id}', [SiteController::class, 'destroyMaster'])->name('master.destroy');
});

// --- СТАНДАРТНІ МАРШРУТИ BREEZE (Авторизація та Кабінет) ---
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';