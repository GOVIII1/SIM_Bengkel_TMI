<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SparepartController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\TransaksiController;

Route::get('/', function () {
    return view('dashboard'); 
});

Route::get('/sparepart', [SparepartController::class, 'index']);
Route::post('/sparepart', [SparepartController::class, 'store']);

Route::get('/jasa', [JasaController::class, 'index']);
Route::post('/jasa', [JasaController::class, 'store']);


Route::get('/transaksi', [TransaksiController::class, 'index']); 
Route::get('/transaksi/create', [TransaksiController::class, 'create']); 
Route::post('/transaksi', [TransaksiController::class, 'store']);

Route::get('/transaksi/{id}/cetak', [TransaksiController::class, 'cetak']);

Route::get('/transaksi/export/excel', [TransaksiController::class, 'exportExcel']);

Route::post('/sparepart/import', [App\Http\Controllers\SparepartController::class, 'importExcel']);

Route::get('/transaksi/kirim-email', [App\Http\Controllers\TransaksiController::class, 'kirimEmail']);

Route::get('/transaksi/export/pdf', [App\Http\Controllers\TransaksiController::class, 'exportPdf']);

Route::put('/sparepart/{id}', [App\Http\Controllers\SparepartController::class, 'update']);
Route::delete('/sparepart/{id}', [App\Http\Controllers\SparepartController::class, 'destroy']);