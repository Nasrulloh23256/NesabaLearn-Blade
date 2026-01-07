<?php

namespace App\Http\Controllers;

use App\Models\QuizQuestion;
use App\Http\Requests\StoreQuizQuestionRequest;
use App\Http\Requests\UpdateQuizQuestionRequest;

/**
 * Menyediakan endpoint CRUD untuk entitas pertanyaan kuis. (Belum diimplementasikan sepenuhnya)
 */
class QuizQuestionController extends Controller
{
    /**
     * Menampilkan daftar pertanyaan kuis. (Belum diimplementasikan)
     */
    public function index()
    {
        //
    }

    /**
     * Menampilkan form pembuatan pertanyaan kuis. (Belum diimplementasikan)
     */
    public function create()
    {
        //
    }

    /**
     * Menyimpan data pertanyaan kuis baru. (Belum diimplementasikan)
     */
    public function store(StoreQuizQuestionRequest $request)
    {
        //
    }

    /**
     * Menampilkan detail sebuah pertanyaan kuis. (Belum diimplementasikan)
     */
    public function show(QuizQuestion $quizQuestion)
    {
        //
    }

    /**
     * Menampilkan form pengeditan pertanyaan kuis. (Belum diimplementasikan)
     */
    public function edit(QuizQuestion $quizQuestion)
    {
        //
    }

    /**
     * Memperbarui data pertanyaan kuis. (Belum diimplementasikan)
     */
    public function update(UpdateQuizQuestionRequest $request, QuizQuestion $quizQuestion)
    {
        //
    }

    /**
     * Menghapus pertanyaan kuis. (Belum diimplementasikan)
     */
    public function destroy(QuizQuestion $quizQuestion)
    {
        //
    }
}
