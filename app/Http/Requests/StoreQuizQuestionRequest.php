<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembuatan pertanyaan kuis baru.
 */
class StoreQuizQuestionRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh menambah pertanyaan kuis.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi terkait data pertanyaan kuis.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //
        ];
    }
}
