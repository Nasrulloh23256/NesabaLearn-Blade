<?php

use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Membatasi rute absensi hanya untuk pengguna yang login.
    Route::post('/meetings/{meeting}/attendances', [AttendanceController::class, 'store'])->name('meetings.attendances.store');
    // Endpoint untuk mencatat kehadiran peserta pada meeting tertentu.
});
