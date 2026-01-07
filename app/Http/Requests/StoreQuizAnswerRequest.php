<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk penyimpanan jawaban kuis baru.
 */
class StoreQuizAnswerRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh mengirim jawaban kuis.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi untuk jawaban kuis.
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
