<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meeting extends Model
{
    /** @use HasFactory<\Database\Factories\MeetingFactory> */
    use HasFactory;

    /**
     * Daftar atribut yang boleh diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'type',
        'description',
        'meeting_date',
        'start_time',
        'end_time',
        'meeting_url',
    ];

    /**
     * Relasi ke koleksi lampiran yang terhubung dengan meeting ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attachments()
    {
        return $this->hasMany(MeetingAttachment::class);
    }

    /**
     * Relasi ke data kehadiran peserta meeting.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Relasi ke materi atau bahan yang tersedia untuk meeting.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function materials()
    {
        return $this->hasMany(MeetingMaterial::class);
    }

    /**
     * Relasi ke kumpulan kuis yang dimiliki oleh meeting.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    /**
     * Relasi ke kumpulan tugas yang harus dikumpulkan peserta meeting.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function assignments()
    {
        return $this->hasMany(MeetingAssignment::class);
    }
}
