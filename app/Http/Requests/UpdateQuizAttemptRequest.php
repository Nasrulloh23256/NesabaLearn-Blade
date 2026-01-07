<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembaruan data percobaan kuis.
 */
class UpdateQuizAttemptRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui percobaan kuis.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi ketika percobaan kuis diperbarui.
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
