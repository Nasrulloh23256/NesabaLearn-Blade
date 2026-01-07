<?php

namespace App\Policies;

use App\Models\Quiz;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk entitas kuis.
 */
class QuizPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar kuis.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat detail kuis.
     */
    public function view(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat membuat kuis baru.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui kuis.
     */
    public function update(User $user, Quiz $quiz): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat menghapus kuis.
     */
    public function delete(User $user, Quiz $quiz): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan kuis.
     */
    public function restore(User $user, Quiz $quiz): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen kuis.
     */
    public function forceDelete(User $user, Quiz $quiz): bool
    {
        return false;
    }
}
