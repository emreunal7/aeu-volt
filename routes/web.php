<?php

use App\Http\Controllers\KarsilastirmaController;
use App\Http\Controllers\SarjController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SarjController::class, 'index'])->name('sarj.index');
Route::post('/sarj-baslat', [SarjController::class, 'sarjBaslat'])->name('sarj.baslat');
Route::post('/surucu-ekle', [SarjController::class, 'surucuEkle'])->name('surucu.ekle');
Route::post('/bakiye-yukle/{id}', [SarjController::class, 'bakiyeYukle'])->name('bakiye.yukle');
Route::delete('/surucu-sil/{id}', [SarjController::class, 'surucuSil'])->name('surucu.sil');
Route::get('/karsilastirma', [KarsilastirmaController::class, 'index'])->name('karsilastirma.index');