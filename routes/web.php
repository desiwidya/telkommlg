<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataQcController;

Route::redirect('/', '/login');

// Auth Routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/authenticate', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes (Protected by auth middleware)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/detail-status/{status}', [DataQcController::class, 'detailStatus'])->name('detail_status');
    Route::get('/detail-bulan', [DataQcController::class, 'detailBulan'])->name('detail_month');

    Route::get('/data-qc', [DataQcController::class, 'index'])->name('data_qc.index');
    Route::get('/data-qc/export', [DataQcController::class, 'export'])->name('data_qc.export');
    Route::get('/data-qc/create', [DataQcController::class, 'create'])->name('data_qc.create');
    Route::get('/data-qc/foto/view/{filename}', [DataQcController::class, 'viewFoto'])->name('data_qc.foto.view');
    Route::get('/data-qc/foto/download/{filename}', [DataQcController::class, 'downloadFoto'])->name('data_qc.foto.download');
    Route::post('/data-qc', [DataQcController::class, 'store'])->name('data_qc.store');
    Route::get('/data-qc/{id}', [DataQcController::class, 'show'])->name('data_qc.show');
    Route::get('/data-qc/{id}/edit', [DataQcController::class, 'edit'])->name('data_qc.edit');
    Route::put('/data-qc/{id}', [DataQcController::class, 'update'])->name('data_qc.update');
    Route::delete('/data-qc/{id}', [DataQcController::class, 'destroy'])->name('data_qc.destroy');
    Route::post('/data-qc/{id}/upload-foto', [DataQcController::class, 'uploadFoto'])->name('data_qc.uploadFoto');
    Route::delete('/data-qc/{id}/foto/{foto_id}', [DataQcController::class, 'deleteFoto'])->name('data_qc.deleteFoto');
    Route::put('/data-qc/{id}/status', [DataQcController::class, 'updateStatus'])->name('data_qc.updateStatus');
    Route::delete('/data-qc/{id}/foto/{foto_id}', [DataQcController::class, 'deleteFoto'])->name('data_qc.deleteFoto');
});
