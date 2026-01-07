<?php

namespace App\Http\Controllers;

use App\Models\QuizAnswer;
use App\Http\Requests\StoreQuizAnswerRequest;
use App\Http\Requests\UpdateQuizAnswerRequest;

/**
 * Mengelola jawaban kuis peserta. (Sebagian fungsi belum diimplementasikan)
 */
class QuizAnswerController extends Controller
{
    /**
     * Menampilkan daftar jawaban kuis. (Belum diimplementasikan)
     */
    public function index()
    {
        //
    }

    /**
     * Menampilkan form pembuatan jawaban kuis. (Belum diimplementasikan)
     */
    public function create()
    {
        //
    }

    /**
     * Menyimpan jawaban kuis baru. (Belum diimplementasikan)
     */
    public function store(StoreQuizAnswerRequest $request)
    {
        //
    }

    /**
     * Menampilkan detail jawaban kuis tertentu. (Belum diimplementasikan)
     */
    public function show(QuizAnswer $quizAnswer)
    {
        //
    }

    /**
     * Menampilkan form pengeditan jawaban kuis. (Belum diimplementasikan)
     */
    public function edit(QuizAnswer $quizAnswer)
    {
        //
    }

    /**
     * Memperbarui data jawaban kuis. (Belum diimplementasikan)
     */
    public function update(UpdateQuizAnswerRequest $request, QuizAnswer $quizAnswer)
    {
        //
    }

    /**
     * Menghapus jawaban kuis. (Belum diimplementasikan)
     */
    public function destroy(QuizAnswer $quizAnswer)
    {
        //
    }
}
