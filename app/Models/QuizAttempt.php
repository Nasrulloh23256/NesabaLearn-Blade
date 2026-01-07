<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Menyimpan data percobaan pengerjaan kuis oleh seorang pengguna.
 */
class QuizAttempt extends Model
{
    /** @use HasFactory<\Database\Factories\QuizAttemptFactory> */
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'quiz_id',
        'started_at',
        'submitted_at',
        'total_score',
        'token',
    ];

    /**
     * Atribut yang otomatis dikonversi ke tipe tertentu.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    /**
     * Relasi ke pengguna yang mengerjakan kuis.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke kuis yang dikerjakan.
     */
    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    /**
     * Relasi ke kumpulan jawaban dalam percobaan ini.
     */
    public function answers()
    {
        return $this->hasMany(QuizAnswer::class);
    }

    /**
     * Mengecek apakah waktu pengerjaan kuis telah habis.
     */
    public function isExpired()
    {
        if (!$this->started_at) {
            return false;
        }

        $timeLimit = $this->quiz->time_limit;
        $expiresAt = $this->started_at->addMinutes($timeLimit);

        return now()->greaterThan($expiresAt);
    }
}
