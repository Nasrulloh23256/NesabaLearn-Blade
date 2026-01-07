<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

/**
 * Validasi untuk proses pencatatan absensi peserta meeting.
 */
class StoreAttendanceRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak melakukan pencatatan absensi.
     */
    public function authorize(): bool
    {
        return Auth::user()->role === 'user';
    }

    /**
     * Mengembalikan aturan validasi yang berlaku.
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
