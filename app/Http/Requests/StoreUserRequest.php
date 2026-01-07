<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

/**
 * Validasi untuk pembuatan akun pengguna baru melalui panel admin.
 */
class StoreUserRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna saat ini boleh membuat user baru.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mengembalikan aturan validasi untuk data pengguna baru.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'string', 'in:admin,teacher,student'],
        ];
    }

    /**
     * Menyediakan pesan kesalahan kustom untuk setiap aturan validasi.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama harus diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',
            'email.required' => 'Email harus diisi.',
            'email.string' => 'Email harus berupa teks.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email tidak boleh lebih dari 255 karakter.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password harus diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'role.required' => 'Role harus diisi.',
            'role.string' => 'Role harus berupa teks.',
            'role.in' => 'Role harus salah satu dari: admin, teacher, student.',
        ];
    }
}
