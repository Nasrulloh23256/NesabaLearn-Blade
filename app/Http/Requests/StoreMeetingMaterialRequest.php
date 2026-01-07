<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk penyimpanan materi meeting baru.
 */
class StoreMeetingMaterialRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak membuat materi.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mengembalikan aturan validasi untuk request materi meeting.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:content,video'],
        ];

        if (request()->input('type') === 'video') {
            $rules['content'] = ['required', 'file', 'mimes:mp4,webm,ogg', 'max:102400'];
        } else {
            $rules['content'] = ['required', 'string'];
        }

        return $rules;
    }

    /**
     * Menyediakan pesan kesalahan yang lebih informatif.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama materi wajib diisi.',
            'name.string' => 'Nama materi harus berupa teks.',
            'name.max' => 'Nama materi tidak boleh lebih dari :max karakter.',
            'content.required' => 'Konten materi wajib diisi.',
            'content.string' => 'Konten materi harus berupa teks.',
            'content.file' => 'File video wajib diunggah.',
            'content.mimes' => 'File video harus berformat MP4, WebM, atau Ogg.',
            'content.max' => 'Ukuran file video tidak boleh lebih dari 100MB.',
            'type.required' => 'Tipe materi wajib diisi.',
            'type.string' => 'Tipe materi harus berupa teks.',
            'type.in' => 'Tipe materi tidak valid.',
        ];
    }
}
