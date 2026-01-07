<?php

namespace App\Policies;

use App\Models\MeetingMaterial;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk materi meeting.
 */
class MeetingMaterialPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar materi.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat materi tertentu.
     */
    public function view(User $user, MeetingMaterial $meetingMaterial): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menambahkan materi.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui materi.
     */
    public function update(User $user, MeetingMaterial $meetingMaterial): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat menghapus materi.
     */
    public function delete(User $user, MeetingMaterial $meetingMaterial): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan materi.
     */
    public function restore(User $user, MeetingMaterial $meetingMaterial): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen materi.
     */
    public function forceDelete(User $user, MeetingMaterial $meetingMaterial): bool
    {
        return false;
    }
}
