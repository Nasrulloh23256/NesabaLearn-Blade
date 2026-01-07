<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembaruan data profil pengguna.
 */
class UpdateProfileRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui profilnya.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mengembalikan aturan validasi untuk data profil.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * Menyediakan pesan kesalahan yang digunakan saat validasi profil gagal.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photo.photo' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus berformat jpg, jpeg, atau png.',
            'photo.max' => 'Foto tidak boleh lebih dari 2MB.',
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
        ];
    }
}
