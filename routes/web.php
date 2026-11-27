<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PotonganController;
use App\Http\Controllers\PremiController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResourceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route(auth()->check() ? 'dashboard' : 'login'));
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin,pimpinan'])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/{code}', [ReportController::class, 'show'])->where('code', 'O-0[1-9]')->name('reports.show');
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/slip-gaji/{bpjs}', [PotonganController::class, 'slip'])->name('potongan.slip');
});

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/data/{resource}', [ResourceController::class, 'index'])->name('resources.index');
    Route::get('/data/{resource}/buat', [ResourceController::class, 'create'])->name('resources.create');
    Route::post('/data/{resource}', [ResourceController::class, 'store'])->name('resources.store');
    Route::get('/data/{resource}/{id}/ubah', [ResourceController::class, 'edit'])->name('resources.edit');
    Route::put('/data/{resource}/{id}', [ResourceController::class, 'update'])->name('resources.update');
    Route::delete('/data/{resource}/{id}', [ResourceController::class, 'destroy'])->name('resources.destroy');

    Route::get('/premi', [PremiController::class, 'index'])->name('premi.index');
    Route::post('/premi', [PremiController::class, 'store'])->name('premi.store');
    Route::get('/potongan', [PotonganController::class, 'index'])->name('potongan.index');
    Route::post('/potongan/{bpjs}/finalisasi', [PotonganController::class, 'finalize'])->name('potongan.finalize');
});
