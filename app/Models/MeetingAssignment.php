<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MeetingAssignment extends Model
{
    use HasFactory;

    /**
     * Direktori penyimpanan default untuk berkas tugas dalam disk publik.
     */
    public const FILE_PATH = 'meetings/assignments';

    /**
     * Daftar atribut yang boleh diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'meeting_id',
        'user_id',
        'description',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'submitted_at',
    ];

    /**
     * Tipe data yang perlu dikonversi otomatis oleh Eloquent.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'submitted_at' => 'datetime',
    ];

    /**
     * Relasi ke entitas meeting yang terkait dengan tugas ini.
     */
    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    /**
     * Relasi ke pengguna yang mengunggah tugas.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
