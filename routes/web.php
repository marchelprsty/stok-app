<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;

// 🟩 Halaman Utama Stok Barang
Route::get('/', [StockController::class, 'index'])->name('stok.index');
Route::get('/stok/export-pdf', [StockController::class, 'exportStock'])->name('stok.export');

// 🟦 Barang Masuk
Route::prefix('stock-in')->name('stock-in.')->group(function () {
    Route::get('/', [StockController::class, 'stockIn'])->name('index');
    Route::post('/store', [StockController::class, 'storeStockIn'])->name('store');
    Route::get('/export-pdf', [StockController::class, 'exportStockIn'])->name('export');
});

// 🟥 Barang Keluar
Route::prefix('stock-out')->name('stock-out.')->group(function () {
    Route::get('/', [StockController::class, 'stockOut'])->name('index');
    Route::post('/store', [StockController::class, 'storeStockOut'])->name('store');
    Route::get('/export-pdf', [StockController::class, 'exportStockOut'])->name('export');
});
