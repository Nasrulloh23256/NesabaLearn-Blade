<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model kuis yang terhubung dengan suatu meeting dan memiliki kumpulan pertanyaan.
 */
class Quiz extends Model
{
    /** @use HasFactory<\Database\Factories\QuizFactory> */
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'meeting_id',
        'title',
        'description',
        'start_time',
        'end_time',
        'minimum_score',
        'time_limit',
    ];

    /**
     * Atribut yang dikonversi otomatis menjadi tipe khusus.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'time_limit' => 'integer',
    ];

    /**
     * Relasi ke meeting pemilik kuis ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }

    /**
     * Relasi ke daftar pertanyaan yang dimiliki kuis.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }

    /**
     * Relasi ke percobaan kuis yang dilakukan peserta.
     */
    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }
}
