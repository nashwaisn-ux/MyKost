<?php

use App\Http\Controllers\Admin\SewaController;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => view('admin.dashboard'))->name('dashboard');
    Route::resource('kamar', KamarController::class)->except('show');

    Route::resource('sewa', SewaController::class)->only(['index', 'create', 'store']);
Route::patch('sewa/{sewa}/checkout', [SewaController::class, 'checkout'])->name('sewa.checkout');
});

Route::middleware(['auth', 'role:penghuni'])->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';