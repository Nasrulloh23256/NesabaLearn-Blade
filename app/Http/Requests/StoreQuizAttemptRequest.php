<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request untuk validasi pembuatan percobaan kuis.
 */
class StoreQuizAttemptRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memulai percobaan kuis.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi untuk percobaan kuis.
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
