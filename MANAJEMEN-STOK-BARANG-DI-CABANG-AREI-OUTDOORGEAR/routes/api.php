<?php
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\Api\ReturController;
use Illuminate\Support\Facades\Route;

Route::post('/midtrans-callback', [SetoranController::class, 'callback']);

Route::get('/retur', [ReturController::class, 'index']);
Route::post('/retur', [ReturController::class, 'store']);