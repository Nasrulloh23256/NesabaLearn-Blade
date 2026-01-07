<?php

namespace App\Policies;

use App\Models\MeetingAttachment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * Kebijakan akses untuk lampiran meeting.
 */
class MeetingAttachmentPolicy
{
    /**
     * Menentukan apakah pengguna dapat melihat daftar lampiran.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat melihat detail lampiran.
     */
    public function view(User $user, MeetingAttachment $meetingAttachment): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menambahkan lampiran.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memperbarui lampiran.
     */
    public function update(User $user, MeetingAttachment $meetingAttachment): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus lampiran.
     */
    public function delete(User $user, MeetingAttachment $meetingAttachment): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat memulihkan lampiran.
     */
    public function restore(User $user, MeetingAttachment $meetingAttachment): bool
    {
        return false;
    }

    /**
     * Menentukan apakah pengguna dapat menghapus permanen lampiran.
     */
    public function forceDelete(User $user, MeetingAttachment $meetingAttachment): bool
    {
        return false;
    }
}
