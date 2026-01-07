<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request untuk validasi pembuatan opsi jawaban pertanyaan kuis.
 */
class StoreQuestionOptionRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh menambahkan opsi jawaban.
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
