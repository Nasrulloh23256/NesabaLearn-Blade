<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembaruan informasi lampiran meeting.
 */
class UpdateMeetingAttachmentRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna dapat mengubah lampiran.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi yang diterapkan pada update lampiran.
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
