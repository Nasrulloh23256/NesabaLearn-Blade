<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembaruan konfigurasi kuis beserta daftar pertanyaannya.
 */
class UpdateQuizRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memperbarui kuis.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mengembalikan aturan validasi untuk pembaruan kuis.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'minimum_score' => 'required|numeric|min:0|max:100',
            'time_limit' => 'required|numeric|min:1',
            'questions' => 'required|array|min:1',
            'questions.*.question' => 'required|string|max:255',
            'questions.*.type' => 'required|in:multiple_choice,essay',
            'questions.*.score' => 'required|numeric|min:0',
            'questions.*.options' => 'required_if:questions.*.type,multiple_choice|array|min:2',
            'questions.*.options.*.option' => 'required_if:questions.*.type,multiple_choice|string|max:255',
            'questions.*.correct_option' => 'required_if:questions.*.type,multiple_choice|numeric',
        ];
    }

    /**
     * Menyediakan pesan kesalahan saat validasi pembaruan kuis gagal.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul quiz harus diisi.',
            'title.max' => 'Judul quiz maksimal 255 karakter.',
            'minimum_score.required' => 'Skor minimum harus diisi.',
            'minimum_score.numeric' => 'Skor minimum harus berupa angka.',
            'minimum_score.min' => 'Skor minimum tidak boleh kurang dari 0.',
            'minimum_score.max' => 'Skor minimum tidak boleh lebih dari 100.',
            'time_limit.required' => 'Batas waktu harus diisi.',
            'time_limit.numeric' => 'Batas waktu harus berupa angka.',
            'time_limit.min' => 'Batas waktu minimal 1 menit.',
            'questions.required' => 'Quiz harus memiliki minimal 1 pertanyaan.',
            'questions.*.question.required' => 'Pertanyaan harus diisi.',
            'questions.*.question.max' => 'Pertanyaan maksimal 255 karakter.',
            'questions.*.type.required' => 'Tipe pertanyaan harus diisi.',
            'questions.*.type.in' => 'Tipe pertanyaan tidak valid.',
            'questions.*.score.required' => 'Skor pertanyaan harus diisi.',
            'questions.*.score.numeric' => 'Skor pertanyaan harus berupa angka.',
            'questions.*.score.min' => 'Skor pertanyaan tidak boleh kurang dari 0.',
            'questions.*.options.required_if' => 'Pilihan jawaban harus diisi untuk pertanyaan pilihan ganda.',
            'questions.*.options.min' => 'Pertanyaan pilihan ganda harus memiliki minimal 2 pilihan jawaban.',
            'questions.*.options.*.option.required_if' => 'Pilihan jawaban harus diisi.',
            'questions.*.options.*.option.max' => 'Pilihan jawaban maksimal 255 karakter.',
            'questions.*.correct_option.required_if' => 'Jawaban benar harus dipilih untuk pertanyaan pilihan ganda.',
        ];
    }
}
