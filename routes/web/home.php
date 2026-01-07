<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::view('/', 'landing.index')->name('landing');
// Rute halaman landing publik.
Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard.index');
// Dashboard internal untuk pengguna terautentikasi.
