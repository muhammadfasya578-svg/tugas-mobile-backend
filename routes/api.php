<?php

use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\SuplaerController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('kategori', KategoriController::class);
Route::apiResource('suplaer', SuplaerController::class);
Route::apiResource('produk', ProdukController::class);
Route::apiResource('metode-pembayaran', MetodePembayaranController::class);
Route::apiResource('transaksi', TransaksiController::class);
