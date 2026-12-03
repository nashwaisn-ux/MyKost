<?php

use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\KeluhanController;
use App\Http\Controllers\Admin\SewaController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\KeluhanSayaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TagihanSayaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman awal: arahkan sesuai status login dan role
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Admin (pemilik kos)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

    // Kamar
    Route::resource('kamar', KamarController::class)->except('show');

    // Sewa (check-in / check-out)
    Route::resource('sewa', SewaController::class)->only(['index', 'create', 'store']);
    Route::patch('sewa/{sewa}/checkout', [SewaController::class, 'checkout'])->name('sewa.checkout');

    // Tagihan dan verifikasi pembayaran
    Route::resource('tagihan', TagihanController::class)->only(['index', 'create', 'store', 'show']);
    Route::patch('pembayaran/{pembayaran}/terima', [VerifikasiController::class, 'terima'])->name('pembayaran.terima');
    Route::patch('pembayaran/{pembayaran}/tolak', [VerifikasiController::class, 'tolak'])->name('pembayaran.tolak');

    // Keluhan (status diubah lewat Ajax)
    Route::get('keluhan', [KeluhanController::class, 'index'])->name('keluhan.index');
    Route::get('keluhan/{keluhan}', [KeluhanController::class, 'show'])->name('keluhan.show');
    Route::patch('keluhan/{keluhan}/status', [KeluhanController::class, 'updateStatus'])->name('keluhan.status');
    Route::patch('keluhan/{keluhan}/tanggapan', [KeluhanController::class, 'tanggapi'])->name('keluhan.tanggapi');

    // Pengumuman
    Route::resource('pengumuman', PengumumanController::class)->except('show');
});

/*
|--------------------------------------------------------------------------
| Penghuni
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:penghuni'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Tagihan saya dan upload bukti bayar
    Route::get('/tagihan', [TagihanSayaController::class, 'index'])->name('tagihan.index');
    Route::get('/tagihan/{tagihan}', [TagihanSayaController::class, 'show'])->name('tagihan.show');
    Route::post('/tagihan/{tagihan}/bayar', [PembayaranController::class, 'store'])->name('tagihan.bayar');

    // Keluhan saya
    Route::resource('keluhan', KeluhanSayaController::class)->only(['index', 'create', 'store', 'show']);
});

/*
|--------------------------------------------------------------------------
| Semua pengguna yang sudah login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Bukti transfer (disk private, akses disaring TagihanPolicy di controller)
    Route::get('/pembayaran/{pembayaran}/bukti', [PembayaranController::class, 'bukti'])
        ->name('pembayaran.bukti');
});

require __DIR__ . '/auth.php';
