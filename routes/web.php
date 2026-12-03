<?php

use App\Http\Controllers\Admin\SewaController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\TagihanSayaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    Route::resource('kamar', KamarController::class)->except('show');

    Route::resource('sewa', SewaController::class)->only(['index', 'create', 'store']);
    Route::patch('sewa/{sewa}/checkout', [SewaController::class, 'checkout'])->name('sewa.checkout');

    Route::resource('tagihan', TagihanController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('pembayaran/{pembayaran}/terima', [VerifikasiController::class, 'terima'])->name('pembayaran.terima');
    Route::patch('pembayaran/{pembayaran}/tolak', [VerifikasiController::class, 'tolak'])->name('pembayaran.tolak');
});

Route::middleware(['auth', 'role:penghuni'])->group(function () {
    Route::get('/dashboard', fn() => view('dashboard'))->name('dashboard');

    Route::get('/tagihan', [TagihanSayaController::class, 'index'])->name('tagihan.index');
    Route::get('/tagihan/{tagihan}', [TagihanSayaController::class, 'show'])->name('tagihan.show');
    Route::post('/tagihan/{tagihan}/bayar', [PembayaranController::class, 'store'])->name('tagihan.bayar');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])
    ->name('pembayaran.bukti');

require __DIR__ . '/auth.php';
