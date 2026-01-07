<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Meeting;
use Carbon\Carbon;
use App\Http\Requests\StoreAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Mengelola proses absensi peserta meeting.
 */
class AttendanceController extends Controller
{
    /**
     * Menampilkan daftar absensi. (Belum diimplementasikan)
     */
    public function index()
    {
        //
    }

    /**
     * Menampilkan form pembuatan absensi baru. (Belum diimplementasikan)
     */
    public function create()
    {
        //
    }

    /**
     * Mencatat absensi peserta untuk suatu meeting.
     */
    public function store(StoreAttendanceRequest $request, Meeting $meeting)
    {
        // Simpan data kehadiran peserta saat ini dengan status hadir.
        $meeting->attendances()->create([
            'user_id' => Auth::id(),
            'datetime' => Carbon::now(),
            'status' => 'present',
        ]);

        return back()->with('success', 'Absensi berhasil dicatat.');
    }

    /**
     * Menampilkan detail absensi tertentu. (Belum diimplementasikan)
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Menampilkan form untuk mengedit absensi. (Belum diimplementasikan)
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Memperbarui data absensi. (Belum diimplementasikan)
     */
    public function update(UpdateAttendanceRequest $request, Attendance $attendance)
    {
        //
    }

    /**
     * Menghapus data absensi. (Belum diimplementasikan)
     */
    public function destroy(Attendance $attendance)
    {
        //
    }
}
