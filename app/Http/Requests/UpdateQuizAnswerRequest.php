<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembaruan jawaban kuis yang sudah tersimpan.
 */
class UpdateQuizAnswerRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui jawaban kuis.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi ketika jawaban kuis diperbarui.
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
