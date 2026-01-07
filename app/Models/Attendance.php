<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk mencatat kehadiran pengguna pada suatu meeting.
 */
class Attendance extends Model
{
    /** @use HasFactory<\Database\Factories\AttendanceFactory> */
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara mass assignment.
     */
    protected $fillable = [
        'user_id',
        'meeting_id',
        'datetime',
        'status',
    ];

    /**
     * Atribut yang dikonversi otomatis ke tipe spesifik.
     */
    protected $casts = [
        'datetime' => 'datetime',
    ];

    /**
     * Relasi ke meeting yang terkait dengan kehadiran ini.
     */
    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    /**
     * Relasi ke pengguna yang melakukan absensi.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
