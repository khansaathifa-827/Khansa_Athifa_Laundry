<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OutletController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\LaporanController;

Route::get('/', [HomeController::class, 'index'])->name('home');


Route::middleware('ceklogin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard: Admin, Kasir, Owner
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Khusus Admin
        Route::middleware('role:Admin')->group(function () {

            Route::get('/outlet', [OutletController::class, 'index'])->name('outlet.index');
            Route::post('/outlet', [OutletController::class, 'store'])->name('outlet.store');
            Route::get('/outlet/{id}/edit', [OutletController::class, 'edit'])->name('outlet.edit');
            Route::put('/outlet/{id}', [OutletController::class, 'update'])->name('outlet.update');
            Route::delete('/outlet/{id}', [OutletController::class, 'destroy'])->name('outlet.destroy');

            Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
            Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
            Route::get('/pengguna/{id}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
            Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
            Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

            Route::get('/paket', [PaketController::class, 'index'])->name('paket.index');
            Route::post('/paket', [PaketController::class, 'store'])->name('paket.store');
            Route::get('/paket/{id}/edit', [PaketController::class, 'edit'])->name('paket.edit');
            Route::put('/paket/{id}', [PaketController::class, 'update'])->name('paket.update');
            Route::delete('/paket/{id}', [PaketController::class, 'destroy'])->name('paket.destroy');
        });

        // Admin dan Kasir
        Route::middleware('role:Admin,Kasir,Owner')->group(function () {

            Route::get('/member', [MemberController::class, 'index'])->name('member.index');
            Route::post('/member', [MemberController::class, 'store'])->name('member.store');
            Route::get('/member/{id}/edit', [MemberController::class, 'edit'])->name('member.edit');
            Route::put('/member/{id}', [MemberController::class, 'update'])->name('member.update');
            Route::delete('/member/{id}', [MemberController::class, 'destroy'])->name('member.destroy');

            Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
            Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
            Route::get('/transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('transaksi.edit');
            Route::put('/transaksi/{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
            Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
        });

        // Admin dan Owner
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->middleware('role:Admin,Owner')
            ->name('laporan.index');
    });


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('cekpengunjung')->group(function () {
    Route::get('/member', [ProfileController::class, 'show'])->name('member.profile');
    Route::put('/member', [ProfileController::class, 'update'])->name('member.update');

    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang', [CartController::class, 'store'])->name('cart.store');
    Route::put('/keranjang/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [CartController::class, 'processCheckout'])->name('checkout.process');
    Route::get('/riwayat-pesanan', [RiwayatController::class, 'index'])->name('riwayat.index');
});
