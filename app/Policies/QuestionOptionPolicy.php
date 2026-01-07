<?php

namespace App\Policies;

use App\Models\QuestionOption;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk opsi jawaban pertanyaan.
 */
class QuestionOptionPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar opsi jawaban.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat opsi jawaban tertentu.
     */
    public function view(User $user, QuestionOption $questionOption): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menambahkan opsi jawaban.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui opsi jawaban.
     */
    public function update(User $user, QuestionOption $questionOption): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus opsi jawaban.
     */
    public function delete(User $user, QuestionOption $questionOption): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan opsi jawaban.
     */
    public function restore(User $user, QuestionOption $questionOption): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen opsi jawaban.
     */
    public function forceDelete(User $user, QuestionOption $questionOption): bool
    {
        return false;
    }
}
