<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMeetingAttachmentRequest;
use App\Http\Requests\UpdateMeetingAttachmentRequest;
use App\Models\Meeting;
use App\Models\MeetingAttachment;

/**
 * Mengatur proses pengelolaan lampiran meeting, termasuk unduhan file privat.
 */
class MeetingAttachmentController extends Controller
{
    /**
     * Menampilkan daftar lampiran. (Belum diimplementasikan)
     */
    public function index()
    {
        //
    }

    /**
     * Menampilkan form pembuatan lampiran baru. (Belum diimplementasikan)
     */
    public function create()
    {
        //
    }

    /**
     * Menyimpan lampiran baru. (Belum diimplementasikan)
     */
    public function store(StoreMeetingAttachmentRequest $request)
    {
        //
    }

    /**
     * Menampilkan detail lampiran. (Belum diimplementasikan)
     */
    public function show(MeetingAttachment $meetingAttachment)
    {
        //
    }

    /**
     * Menampilkan form pengeditan lampiran. (Belum diimplementasikan)
     */
    public function edit(MeetingAttachment $meetingAttachment)
    {
        //
    }

    /**
     * Memperbarui data lampiran. (Belum diimplementasikan)
     */
    public function update(UpdateMeetingAttachmentRequest $request, MeetingAttachment $meetingAttachment)
    {
        //
    }

    /**
     * Menghapus lampiran. (Belum diimplementasikan)
     */
    public function destroy(MeetingAttachment $meetingAttachment)
    {
        //
    }

    /**
     * Mengunduh lampiran tertentu yang disimpan sebagai file privat.
     */
    public function download(Meeting $meeting, MeetingAttachment $attachment)
    {
        // Pastikan lampiran berasal dari meeting yang sama.
        if ($attachment->meeting_id !== $meeting->id) {
            abort(404);
        }

        // Tentukan lokasi file pada storage privat.
        $path = storage_path('app/private/meetings/' . $meeting->id . '/' . $attachment->file_name);

        // Gagal jika file fisik tidak ditemukan.
        if (!file_exists($path)) {
            abort(404);
        }

        // Kembalikan respons unduhan dengan nama file ramah pengguna.
        return response()->download($path, $attachment->title);
    }
}
