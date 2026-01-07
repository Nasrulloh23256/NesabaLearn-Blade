<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk entitas absensi.
 */
class AttendancePolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar absensi.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat detail absensi.
     */
    public function view(User $user, Attendance $attendance): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat membuat data absensi.
     */
    public function create(User $user): bool
    {
        return $user->role === 'user';
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui absensi.
     */
    public function update(User $user, Attendance $attendance): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus absensi.
     */
    public function delete(User $user, Attendance $attendance): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan absensi.
     */
    public function restore(User $user, Attendance $attendance): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen absensi.
     */
    public function forceDelete(User $user, Attendance $attendance): bool
    {
        return false;
    }
}
