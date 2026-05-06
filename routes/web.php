<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BangunanController;

Route::get('/', function () {
    return redirect('/bangunan');
});

Route::get('/bangunan', [BangunanController::class, 'index'])->name('bangunan.index');
Route::get('/bangunan/tambah', [BangunanController::class, 'create'])->name('bangunan.create');
Route::post('/bangunan/tambah', [BangunanController::class, 'store'])->name('bangunan.store');

Route::get('/bangunan/edit/{id}', [BangunanController::class, 'edit'])->name('bangunan.edit');
Route::put('/bangunan/edit/{id}', [BangunanController::class, 'update'])->name('bangunan.update');

Route::delete('/bangunan/hapus/{id}', [BangunanController::class, 'destroy'])->name('bangunan.destroy');