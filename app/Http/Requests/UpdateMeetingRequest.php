<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi untuk pembaruan data meeting yang sudah ada.
 */
class UpdateMeetingRequest extends FormRequest
{
    /**
     * Menentukan apakah pengguna berhak memperbarui data meeting.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Mengembalikan aturan validasi untuk pembaruan meeting.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:editorial,article'],
            'description' => ['nullable', 'string'],
            'meeting_date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'meeting_url' => ['nullable', 'url', 'max:255'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png'],
            'materials' => ['nullable', 'array'],
            'materials.*' => ['nullable', 'file', 'max:10240', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx'],
        ];
    }

    /**
     * Menyediakan pesan kesalahan kustom ketika validasi gagal.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul pertemuan wajib diisi.',
            'title.string' => 'Judul pertemuan harus berupa teks.',
            'title.max' => 'Judul pertemuan tidak boleh lebih dari 255 karakter.',
            'type.required' => 'Tipe pertemuan wajib diisi.',
            'type.string' => 'Tipe pertemuan harus berupa teks.',
            'type.in' => 'Tipe pertemuan harus berupa editorial atau article.',
            'description.string' => 'Deskripsi pertemuan harus berupa teks.',
            'meeting_date.required' => 'Tanggal pertemuan wajib diisi.',
            'meeting_date.date' => 'Format tanggal pertemuan tidak valid.',
            'start_time.required' => 'Waktu mulai pertemuan wajib diisi.',
            'start_time.date_format' => 'Format waktu mulai pertemuan harus berupa jam:menit (HH:mm).',
            'end_time.required' => 'Waktu selesai pertemuan wajib diisi.',
            'end_time.date_format' => 'Format waktu selesai pertemuan harus berupa jam:menit (HH:mm).',
            'end_time.after' => 'Waktu selesai pertemuan harus setelah waktu mulai pertemuan.',
            'meeting_url.url' => 'URL pertemuan harus berupa tautan yang valid.',
            'meeting_url.max' => 'URL pertemuan tidak boleh lebih dari 255 karakter.',
            'attachments.array' => 'Lampiran harus berupa kumpulan file.',
            'attachments.*.file' => 'Lampiran harus berupa file yang valid.',
            'attachments.*.max' => 'Ukuran file lampiran tidak boleh lebih dari 10MB.',
            'attachments.*.mimes' => 'Format file lampiran harus berupa PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, JPEG, atau PNG.',
            'materials.array' => 'Materi harus berupa kumpulan file.',
            'materials.*.file' => 'Materi harus berupa file yang valid.',
            'materials.*.max' => 'Ukuran file materi tidak boleh lebih dari 10MB.',
            'materials.*.mimes' => 'Format file materi harus berupa PDF, DOC, DOCX, XLS, XLSX, PPT, atau PPTX.',
        ];
    }
}
