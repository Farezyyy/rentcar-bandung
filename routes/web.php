<?php

use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\RentalController as AdminRentalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route publik (belum login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/mobil/{car}', [HomeController::class, 'show'])->name('cars.show');

/*
|--------------------------------------------------------------------------
| Semua pengguna yang sudah login
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Profil bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // URL lama /dashboard tetap hidup, isinya langsung dialihkan sesuai role
    Route::get('/dashboard', [DashboardController::class, 'redirect'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Area pelanggan
|--------------------------------------------------------------------------
*/
Route::middleware('auth')
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');

        // Booking dibuat user; aturan tanggal dihitung di RentalController
        Route::get('/rental', [RentalController::class, 'index'])->name('rentals.index');
        Route::get('/mobil/{car}/booking', [RentalController::class, 'create'])->name('rentals.create');
        Route::post('/mobil/{car}/booking', [RentalController::class, 'store'])->name('rentals.store');
        Route::get('/rental/{rental}', [RentalController::class, 'show'])->name('rentals.show');
        Route::post('/rental/{rental}/batalkan', [RentalController::class, 'batalkan'])->name('rentals.batalkan');

        // Pembayaran: satu rental satu pembayaran (unggah bukti + nominal)
        Route::get('/rental/{rental}/pembayaran', [PaymentController::class, 'create'])->name('payments.create');
        Route::post('/rental/{rental}/pembayaran', [PaymentController::class, 'store'])->name('payments.store');
    });

/*
|--------------------------------------------------------------------------
| Area admin
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // CRUD data master (7 method standar: index, create, store, show, edit, update, destroy)
        Route::resource('categories', CategoryController::class);
        Route::resource('cars', CarController::class);

        // Admin tidak membuat booking (itu dari pelanggan), jadi create & store dikecualikan
        Route::resource('rentals', AdminRentalController::class)->except(['create', 'store']);
        Route::post('rental/{rental}/status', [AdminRentalController::class, 'ubahStatus'])->name('rentals.status');

        // Pembayaran: admin hanya melihat, memverifikasi, atau menolak
        Route::get('payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::post('payment/{payment}/verifikasi', [AdminPaymentController::class, 'verifikasi'])->name('payments.verifikasi');
        Route::post('payment/{payment}/tolak', [AdminPaymentController::class, 'tolak'])->name('payments.tolak');
    });

require __DIR__.'/auth.php';
