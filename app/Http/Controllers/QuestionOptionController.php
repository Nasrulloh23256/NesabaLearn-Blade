<?php

namespace App\Http\Controllers;

use App\Models\QuestionOption;
use App\Http\Requests\StoreQuestionOptionRequest;
use App\Http\Requests\UpdateQuestionOptionRequest;

/**
 * Mengatur opsi jawaban untuk pertanyaan kuis. (Sebagian besar endpoint belum diimplementasikan)
 */
class QuestionOptionController extends Controller
{
    /**
     * Menampilkan daftar opsi pertanyaan. (Belum diimplementasikan)
     */
    public function index()
    {
        //
    }

    /**
     * Menampilkan form pembuatan opsi baru. (Belum diimplementasikan)
     */
    public function create()
    {
        //
    }

    /**
     * Menyimpan opsi baru untuk sebuah pertanyaan. (Belum diimplementasikan)
     */
    public function store(StoreQuestionOptionRequest $request)
    {
        //
    }

    /**
     * Menampilkan detail opsi tertentu. (Belum diimplementasikan)
     */
    public function show(QuestionOption $questionOption)
    {
        //
    }

    /**
     * Menampilkan form pengeditan opsi. (Belum diimplementasikan)
     */
    public function edit(QuestionOption $questionOption)
    {
        //
    }

    /**
     * Memperbarui opsi pertanyaan. (Belum diimplementasikan)
     */
    public function update(UpdateQuestionOptionRequest $request, QuestionOption $questionOption)
    {
        //
    }

    /**
     * Menghapus opsi dari pertanyaan. (Belum diimplementasikan)
     */
    public function destroy(QuestionOption $questionOption)
    {
        //
    }
}
