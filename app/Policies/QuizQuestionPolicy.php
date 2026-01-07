<?php

namespace App\Policies;

use App\Models\QuizQuestion;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk pertanyaan kuis.
 */
class QuizQuestionPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar pertanyaan kuis.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat pertanyaan kuis tertentu.
     */
    public function view(User $user, QuizQuestion $quizQuestion): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat membuat pertanyaan kuis.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui pertanyaan kuis.
     */
    public function update(User $user, QuizQuestion $quizQuestion): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus pertanyaan kuis.
     */
    public function delete(User $user, QuizQuestion $quizQuestion): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan pertanyaan kuis.
     */
    public function restore(User $user, QuizQuestion $quizQuestion): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen pertanyaan kuis.
     */
    public function forceDelete(User $user, QuizQuestion $quizQuestion): bool
    {
        return false;
    }
}
