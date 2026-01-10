<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\TopsisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. ZONA PUBLIC (USER BIASA / GUEST)
// ==========================================

Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/kos/{id}', [FrontController::class, 'detail'])->name('front.detail');
Route::get('/rekomendasi', [FrontController::class, 'kuesioner'])->name('front.kuesioner');
Route::post('/rekomendasi/hitung', [FrontController::class, 'hitung'])->name('front.hitung');

// Route Auth (Login/Logout)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================================
// 2. ZONA ADMIN (PROTECTED)
// ==========================================

Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // CRUD Kos
    Route::resource('kos', KosController::class);

    // Kriteria & Bobot
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
    Route::get('/kriteria/create', [KriteriaController::class, "create"])->name('kriteria.create');
    Route::put('/kriteria/update', [KriteriaController::class, 'update'])->name('kriteria.update');
    Route::delete('/kriteria/destroy/{id}', [KriteriaController::class, 'destroy'])->name('kriteria.destroy');
    Route::post('/kriteria/store', [KriteriaController::class, 'store'])->name('kriteria.store');

    // Hasil TOPSIS
    Route::get('/topsis/result', [TopsisController::class, 'result'])->name('topsis.result');
});