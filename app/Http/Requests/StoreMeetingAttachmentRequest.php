<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request untuk validasi penambahan lampiran meeting.
 */
class StoreMeetingAttachmentRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna diperbolehkan menambahkan lampiran.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Mengembalikan aturan validasi untuk lampiran meeting.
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
