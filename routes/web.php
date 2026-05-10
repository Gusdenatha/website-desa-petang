<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;

Route::get('/', [FrontendController::class, 'beranda'])->name('beranda');
Route::get('/profil', [FrontendController::class, 'profil'])->name('profil');
Route::get('/berita', [FrontendController::class, 'berita'])->name('berita');
Route::get('/berita/{slug}', [FrontendController::class, 'beritaDetail'])->name('berita.detail');
Route::get('/galeri', [FrontendController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [FrontendController::class, 'kontak'])->name('kontak');
Route::get('/potensi', [FrontendController::class, 'potensi'])->name('potensi');
Route::post('/kontak', [FrontendController::class, 'pesanKirim'])->name('kontak.kirim');