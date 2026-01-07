<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembaruan pertanyaan kuis.
 */
class UpdateQuizQuestionRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui pertanyaan kuis.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi untuk data pertanyaan kuis.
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
