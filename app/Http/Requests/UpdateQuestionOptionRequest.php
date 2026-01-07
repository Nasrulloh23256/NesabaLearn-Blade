<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembaruan opsi jawaban pertanyaan kuis.
 */
class UpdateQuestionOptionRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui opsi jawaban.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi untuk data opsi jawaban.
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
