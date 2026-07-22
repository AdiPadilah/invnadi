<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\ActivityLogController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard/stats', [DashboardController::class, 'stats'])
    ->middleware(['auth'])->name('dashboard.stats');

// Route publik detail barang untuk scan QR Code dari HP tanpa harus login
Route::get('/barang/{barang}', [BarangController::class, 'show'])
    ->whereNumber('barang')
    ->name('barang.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('user', UserController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('lokasi', LokasiController::class);
    Route::get('/barang/laporan', [BarangController::class, 'cetakLaporan'])->name('barang.laporan');
    Route::resource('barang', BarangController::class)->except(['show']);

    // Stock Opname
    Route::post('/stock-opname/{stockOpname}/selesai', [StockOpnameController::class, 'selesai'])->name('stock-opname.selesai');
    Route::get('/stock-opname/{stockOpname}/isi', [StockOpnameController::class, 'isi'])->name('stock-opname.isi');
    Route::post('/stock-opname/{stockOpname}/isi', [StockOpnameController::class, 'simpanIsi'])->name('stock-opname.simpan-isi');
    Route::resource('stock-opname', StockOpnameController::class);

    // Activity Log (admin only)
    Route::get('/activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index')->middleware('role:admin');

});

require __DIR__.'/auth.php';
