<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LoginController;


/* Login */

Route::get('/login', [LoginController::class, 'index']);

Route::get('/redirect/google', [LoginController::class, 'redirectToGoogle']);

Route::get('/callback/google', [LoginController::class, 'googleCallback']);


/* Aplikasi - Wajib Login */

Route::middleware('auth')->group(function () {

    /* Dashboard */

    Route::get('/', [DashboardController::class, 'index']);


    /* Produk */

    Route::get('/produk', [ProdukController::class, 'index']);

    Route::get('/produk/create', [ProdukController::class, 'create']);

    Route::post('/produk/create/{produk?}', [ProdukController::class, 'store']);

    Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit']);

    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy']);


    /* Kategori */

    Route::get('/kategori', [KategoriController::class, 'index']);

    Route::get('/kategori/create', [KategoriController::class, 'create']);

    Route::post('/kategori/create/{kategori?}', [KategoriController::class, 'store']);

    Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit']);

    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy']);


    /* Pelanggan */

    Route::get('/pelanggan', [PelangganController::class, 'index']);

    Route::get('/pelanggan/create', [PelangganController::class, 'create']);

    Route::post('/pelanggan/create/{pelanggan?}', [PelangganController::class, 'store']);

    Route::get('/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])
        ->name('pelanggan.edit');

    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
        ->name('pelanggan.destroy');


    /* Logout */

    Route::post('/logout', function () {

        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/login');

    })->name('logout');

});