
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard setelah login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

// Semua route yang membutuhkan login
Route::middleware('auth')->group(function () {

    // CRUD layanan hanya untuk Admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('layanan', LayananController::class);

        // Mengubah status transaksi hanya untuk Admin
        Route::patch('/transaksi/{transaksi}/status',
            [TransaksiController::class, 'updateStatus']
        )->name('transaksi.updateStatus');

        // Edit, update, dan hapus transaksi hanya untuk Admin
        Route::get('/transaksi/{transaksi}/edit',
            [TransaksiController::class, 'edit']
        )->name('transaksi.edit');

        Route::put('/transaksi/{transaksi}',
            [TransaksiController::class, 'update']
        )->name('transaksi.update');

        Route::delete('/transaksi/{transaksi}',
            [TransaksiController::class, 'destroy']
        )->name('transaksi.destroy');
    });

    // Admin dan Kasir bisa melihat dan menambahkan transaksi
    Route::middleware('role:admin,kasir')->group(function () {

        Route::get('/transaksi',
            [TransaksiController::class, 'index']
        )->name('transaksi.index');

        Route::get('/transaksi/create',
            [TransaksiController::class, 'create']
        )->name('transaksi.create');

        Route::post('/transaksi',
            [TransaksiController::class, 'store']
        )->name('transaksi.store');
    });

    // Pengaturan profil
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Route Login dan Register Breeze
require __DIR__.'/auth.php';
