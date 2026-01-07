<?php

namespace App\Policies;

use App\Models\QuizAnswer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk jawaban kuis.
 */
class QuizAnswerPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar jawaban kuis.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat detail jawaban kuis.
     */
    public function view(User $user, QuizAnswer $quizAnswer): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat membuat jawaban kuis.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui jawaban kuis.
     */
    public function update(User $user, QuizAnswer $quizAnswer): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus jawaban kuis.
     */
    public function delete(User $user, QuizAnswer $quizAnswer): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan jawaban kuis.
     */
    public function restore(User $user, QuizAnswer $quizAnswer): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen jawaban kuis.
     */
    public function forceDelete(User $user, QuizAnswer $quizAnswer): bool
    {
        return false;
    }
}
