<?php

namespace App\Policies;

use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk percobaan kuis.
 */
class QuizAttemptPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar percobaan kuis.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat detail percobaan kuis.
     */
    public function view(User $user, QuizAttempt $quizAttempt): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat membuat percobaan kuis.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui percobaan kuis.
     */
    public function update(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Menentukan apakah pengguna dapat menghapus percobaan kuis.
     */
    public function delete(User $user, QuizAttempt $quizAttempt): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan percobaan kuis.
     */
    public function restore(User $user, QuizAttempt $quizAttempt): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen percobaan kuis.
     */
    public function forceDelete(User $user, QuizAttempt $quizAttempt): bool
    {
        return false;
    }
}
