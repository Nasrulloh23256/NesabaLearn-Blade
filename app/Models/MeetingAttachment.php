<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk menyimpan informasi lampiran yang terhubung dengan meeting.
 */
class MeetingAttachment extends Model
{
    /** @use HasFactory<\Database\Factories\MeetingAttachmentFactory> */
    use HasFactory;

    /**
     * Direktori default penyimpanan lampiran pada disk publik.
     */
    const FILE_PATH = 'meetings/attachments';

    /**
     * Atribut yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'meeting_id',
        'title',
        'type',
        'path'
    ];

    /**
     * Relasi ke entitas meeting yang memiliki lampiran ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }
}
