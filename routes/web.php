<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Redirect root ("/") langsung ke halaman mahasiswa
Route::get('/', function () {
    return redirect()->route('mahasiswa.index');
});

// Tambahkan route untuk controller Mahasiswa
Route::resource('mahasiswa', MahasiswaController::class)->except(['show']);

// Route tambahan untuk mengambil data JSON via AJAX
Route::get('/mahasiswa/get-data', [MahasiswaController::class, 'getData'])
    ->name('mahasiswa.get-data');
