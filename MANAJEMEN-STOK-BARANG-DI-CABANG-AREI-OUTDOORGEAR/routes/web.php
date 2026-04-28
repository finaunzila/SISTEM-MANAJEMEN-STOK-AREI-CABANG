<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PermintaanStokController;
use App\Http\Controllers\ReturController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\SetoranController; 

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Produk 
    Route::resource('produk', ProdukController::class);

    // Stok
    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::get('/stok/{id}', [StokController::class, 'show'])->name('stok.show');

    // Permintaan Stok 
    Route::resource('permintaan', PermintaanStokController::class);
    
    // Retur 
    Route::prefix('retur')->group(function () {
        Route::get('/', [ReturController::class, 'index'])->name('retur.index');
        Route::get('/create', [ReturController::class, 'create'])->name('retur.create');
        Route::post('/store', [ReturController::class, 'store'])->name('retur.store');
        Route::get('/{id}/edit', [ReturController::class, 'edit'])->name('retur.edit');
        Route::put('/{id}', [ReturController::class, 'update'])->name('retur.update');
        Route::delete('/{id}', [ReturController::class, 'destroy'])->name('retur.destroy');
    });

    // Penerimaan Stok
    Route::prefix('penerimaan')->group(function () {
        Route::get('/', [PenerimaanController::class, 'index'])->name('penerimaan.index');
        Route::get('/tambah', [PenerimaanController::class, 'create'])->name('penerimaan.create');
        Route::get('/detail/{id}', [PenerimaanController::class, 'detail'])->name('penerimaan.detail');
        Route::get('/edit/{id}', [PenerimaanController::class, 'edit'])->name('penerimaan.edit');
        Route::get('/{id}', [PenerimaanController::class, 'show'])->name('penerimaan.show');
        
        // Action Penerimaan
        Route::post('/draft', [PenerimaanController::class, 'storeDraft']);
        Route::post('/{id}/detail', [PenerimaanController::class, 'addDetail']);
        Route::put('/{id}', [PenerimaanController::class, 'update']);
        Route::put('/detail/{id}', [PenerimaanController::class, 'updateDetail']);
        Route::delete('/{id}', [PenerimaanController::class, 'destroy']);
        Route::delete('/detail/{id}', [PenerimaanController::class, 'deleteDetail']);
        Route::post('/{id}/finalize', [PenerimaanController::class, 'finalize']);
    });

    // Setoran Cabang & Midtrans
    Route::prefix('setoran')->group(function () {
        Route::get('/', [SetoranController::class, 'index'])->name('setoran.index');
        Route::get('/create', [SetoranController::class, 'create'])->name('setoran.create');
        Route::post('/store', [SetoranController::class, 'store'])->name('setoran.store');
        Route::get('/{id}', [SetoranController::class, 'show'])->name('setoran.show');
        Route::get('/success/{id}', [SetoranController::class, 'success'])->name('setoran.success');
    });
});


Route::post('/midtrans-callback', [SetoranController::class, 'callback']);