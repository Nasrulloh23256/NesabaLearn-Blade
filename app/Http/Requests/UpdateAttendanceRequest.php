<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request untuk validasi pembaruan data absensi.
 */
class UpdateAttendanceRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna boleh memperbarui absensi.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi yang diterapkan saat update.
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
