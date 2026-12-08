<?php

use App\Http\Controllers\ActivitiesController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinansialController;
use App\Http\Controllers\LaporanAktivitasController;
use App\Http\Controllers\LaporanKeuanganController;
use App\Http\Controllers\LaporanTripController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', 'login')->name('home');

require __DIR__ . '/settings.php';

// category
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/category', [CategoryController::class, 'index'])->name('category');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/category/create', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/delete/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    // transaksi trips dan daily activity

    Route::get('/trip', [TripController::class, 'index'])->name('trip');
    Route::get('/trip/tambah', [TripController::class, 'create'])->name('Trip.tambah');
    Route::post('/trip/store', [TripController::class, 'store'])->name('trip.store');
    Route::get('/trip/edit/{id}', [TripController::class, 'edit'])->name('trip.edit');
    Route::put('/trip/update/{id}', [TripController::class, 'update'])->name('trip.update');
    Route::delete('/trip/delete/{id}', [TripController::class, 'destroy'])->name('trip.destroy');

    // daily activity

    Route::get('/activity/tambah/{trip_id}', [ActivitiesController::class, 'create'])->name('daily_activity.create');
    Route::post('/activity/store', [ActivitiesController::class, 'store'])->name('daily_activity.store');


    Route::get('/finansial', [FinansialController::class, 'index'])->name('finansial');
    Route::get('/finansial/create', [FinansialController::class, 'create'])->name('finansial.create');
    Route::post('/finansial/store', [FinansialController::class, 'store'])->name('finansial.store');
    Route::post('/finansial/saldo', [FinansialController::class, 'saldoStore'])->name('finansial.saldo.store');
    Route::get('/finansial/edit/{id}', [FinansialController::class, 'edit'])->name('finansial.edit');
    Route::get('/finansial/detail/{id}', [FinansialController::class, 'detail'])->name('finansial.detail');
    Route::put('/finansial/detail/{id}', [FinansialController::class, 'saveBreakdown'])->name('finansial.breakdown');
    Route::put('/finansial/update/{id}', [FinansialController::class, 'update'])->name('finansial.update');
    Route::delete('/finansial/delete/{id}', [FinansialController::class, 'destroy'])->name('finansial.destroy');

    // laporan
    Route::get('/laporan/keuangan', [LaporanKeuanganController::class, 'index'])->name('laporan.keuangan');
    Route::get('/laporan/keuangan/export', [LaporanKeuanganController::class, 'export'])->name('laporan.keuangan.export');
    Route::get('/laporan/trip', [LaporanTripController::class, 'index'])->name('laporan.trip');
    Route::get('/laporan/trip/export', [LaporanTripController::class, 'export'])->name('laporan.trip.export');
    Route::get('/laporan/aktivitas', [LaporanAktivitasController::class, 'index'])->name('laporan.aktivitas');
    Route::get('/laporan/aktivitas/export', [LaporanAktivitasController::class, 'export'])->name('laporan.aktivitas.export');
});
