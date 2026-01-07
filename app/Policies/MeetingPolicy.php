<?php

namespace App\Policies;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk entitas meeting.
 */
class MeetingPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar meeting.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat detail meeting tertentu.
     */
    public function view(User $user, Meeting $meeting): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat membuat meeting baru.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui data meeting.
     */
    public function update(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat menghapus meeting.
     */
    public function delete(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan meeting yang terhapus.
     */
    public function restore(User $user, Meeting $meeting): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen meeting.
     */
    public function forceDelete(User $user, Meeting $meeting): bool
    {
        return false;
    }
}
