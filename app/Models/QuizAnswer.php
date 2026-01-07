<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Menyimpan jawaban peserta untuk tiap pertanyaan dalam percobaan kuis.
 */
class QuizAnswer extends Model
{
    /** @use HasFactory<\Database\Factories\QuizAnswerFactory> */
    use HasFactory;

    /**
     * Atribut yang diizinkan untuk mass assignment.
     */
    protected $fillable = [
        'quiz_attempt_id',
        'quiz_question_id',
        'question_option_id',
        'answer',
        'score',
    ];

    /**
     * Relasi ke pertanyaan yang dijawab.
     */
    public function question()
    {
        return $this->belongsTo(QuizQuestion::class, 'quiz_question_id');
    }

    /**
     * Relasi ke opsi jawaban yang dipilih (untuk pilihan ganda).
     */
    public function option()
    {
        return $this->belongsTo(QuestionOption::class);
    }

    /**
     * Relasi ke percobaan kuis tempat jawaban ini tercatat.
     */
    public function attempt()
    {
        return $this->belongsTo(QuizAttempt::class, 'quiz_attempt_id');
    }
}
