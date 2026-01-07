<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Mengatur alur pengerjaan kuis oleh peserta, mulai dari memulai, menyimpan progres, hingga penilaian.
 */
class QuizAttemptController extends Controller
{
    /**
     * Memulai percobaan kuis baru, kecuali masih ada percobaan aktif.
     */
    public function start(Meeting $meeting, Quiz $quiz)
    {
        // Cari percobaan yang belum diselesaikan oleh pengguna.
        $existingAttempt = $quiz->quizAttempts()
            ->where('user_id', Auth::id())
            ->whereNull('submitted_at')
            ->first();

        if ($existingAttempt) {
            return redirect()->route('meetings.quizzes.attempt.show', [
                'meeting' => $meeting,
                'quiz' => $quiz
            ]);
        }

        // Create new attempt with token
        $attempt = $quiz->quizAttempts()->create([
            'user_id' => Auth::id(),
            'started_at' => now(),
            'token' => Str::random(32),
        ]);

        return redirect()->route('meetings.quizzes.attempt.show', [
            'meeting' => $meeting,
            'quiz' => $quiz
        ]);
    }

    /**
     * Melanjutkan percobaan kuis yang belum diselesaikan.
     */
    public function continue(Meeting $meeting, Quiz $quiz)
    {
        $attempt = $quiz->quizAttempts()
            ->where('user_id', Auth::id())
            ->whereNull('submitted_at')
            ->firstOrFail();

        return redirect()->route('meetings.quizzes.attempt.show', [
            'meeting' => $meeting,
            'quiz' => $quiz
        ]);
    }

    /**
     * Menampilkan halaman pengerjaan kuis dengan batas waktu yang tersisa.
     */
    public function show(Meeting $meeting, Quiz $quiz)
    {
        $attempt = $quiz->quizAttempts()
            ->where('user_id', Auth::id())
            ->whereNull('submitted_at')
            ->firstOrFail();

        // Hitung sisa waktu pengerjaan (dalam detik).
        $timeLimit = $quiz->time_limit * 60; // Konversi menit ke detik.
        $timeElapsed = now()->diffInSeconds($attempt->started_at);
        $timeLeft = max(0, $timeLimit - $timeElapsed);

        // Jika waktu habis, secara otomatis submit jawaban.
        if ($timeLeft <= 0) {
            return $this->submit($meeting, $quiz);
        }

        return view('apps.quizzes.attempt', [
            'meeting' => $meeting,
            'quiz' => $quiz->load('questions.options'),
            'quizAttempt' => $attempt,
            'timeLeft' => $timeLeft
        ]);
    }

    /**
     * Menyimpan progres jawaban peserta secara berkala.
     */
    public function save(Request $request, Meeting $meeting, Quiz $quiz)
    {
        $attempt = $quiz->quizAttempts()
            ->where('user_id', Auth::id())
            ->whereNull('submitted_at')
            ->firstOrFail();

        // Batalkan penyimpanan jika waktu pengerjaan telah habis.
        if ($attempt->isExpired()) {
            return response()->json(['message' => 'Quiz time has expired'], 403);
        }

        // Simpan jawaban terbaru, hapus jawaban lama agar tidak dobel.
        $attempt->answers()->delete();
        foreach ($request->answers as $answer) {
            $question = Quiz::find($quiz->id)
                ->questions()
                ->where('id', $answer['quiz_question_id'])
                ->first();

            $attempt->answers()->create([
                'quiz_question_id' => $answer['quiz_question_id'],
                'question_option_id' => $question->type === 'multiple_choice' ? ($answer['selected_options'][0] ?? null) : null,
                'answer' => $question->type === 'essay' ? $answer['essay_answer'] : null
            ]);
        }

        return response()->json(['message' => 'Progress saved']);
    }

    /**
     * Mengirim jawaban akhir peserta dan menghitung skor otomatis.
     */
    public function submit(Request $request, Meeting $meeting, Quiz $quiz)
    {
        $attempt = $quiz->quizAttempts()
            ->where('user_id', Auth::id())
            ->whereNull('submitted_at')
            ->firstOrFail();

        // Simpan jawaban final bila dikirim melalui request.
        $attempt->answers()->delete();
        if ($request->has('answers')) {
            foreach ($request->answers as $answer) {
                $question = Quiz::find($quiz->id)
                    ->questions()
                    ->where('id', $answer['quiz_question_id'])
                    ->first();

                $attempt->answers()->create([
                    'quiz_question_id' => $answer['quiz_question_id'],
                    'question_option_id' => $question->type === 'multiple_choice' ? ($answer['selected_options'][0] ?? null) : null,
                    'answer' => $question->type === 'essay' ? $answer['essay_answer'] : null,
                    'score' => $question->type === 'essay' ? 0 : null
                ]);
            }
        }
        
        // Hitung skor total untuk soal pilihan ganda.
        $totalScore = 0;
        $maxScore = 0;

        foreach ($attempt->answers as $answer) {
            $question = $answer->question;
            
            if ($question->type === 'multiple_choice') {
                $maxScore += $question->score;
                $correctOptions = $question->options()->where('is_correct', true)->pluck('id')->toArray();
                $selectedOptions = $answer->question_option_id ? [$answer->question_option_id] : [];
                
                if ($selectedOptions == $correctOptions) {
                    $totalScore += $question->score;
                    $answer->update(['score' => $question->score]);
                } else {
                    $answer->update(['score' => 0]);
                }
            }
        }

        $score = $answer->sum('score');

        // Update attempt
        $attempt->update([
            'submitted_at' => now(),
            'total_score' => $score
        ]);

        return response()->json([
            'message' => 'Quiz submitted successfully',
            'redirect_url' => route('meetings.quizzes.attempts.detail', [$meeting->id, $quiz->id, $attempt->id])
        ]);
    }

    /**
     * Menampilkan daftar percobaan kuis milik pengguna saat ini.
     */
    public function index(Meeting $meeting, Quiz $quiz)
    {
        $attempts = $quiz->quizAttempts()
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('apps.quizzes.attempts.index', [
            'meeting' => $meeting,
            'quiz' => $quiz,
            'attempts' => $attempts
        ]);
    }

    /**
     * Menampilkan detail satu percobaan kuis beserta jawaban di dalamnya.
     */
    public function detail(Meeting $meeting, Quiz $quiz, QuizAttempt $attempt)
    {
        // Pastikan pengguna hanya bisa melihat percobaannya sendiri.
        if ($attempt->user_id !== Auth::id()) {
            abort(403);
        }

        return view('apps.quizzes.attempts.detail', [
            'meeting' => $meeting,
            'quiz' => $quiz,
            'attempt' => $attempt->load('answers.question.options')
        ]);
    }

    /**
     * Memperbarui nilai jawaban esai oleh pengajar atau pemilik kuis.
     */
    public function updateScore(QuizAnswer $answer, Request $request)
    {
        // Validasi bahwa jawaban berasal dari percobaan milik pengguna aktif.
        if ($answer->attempt->user_id !== Auth::id()) {
            abort(403);
        }

        // Validasi input skor agar tidak melebihi skor maksimal soal.
        $request->validate([
            'score' => ['required', 'integer', 'min:0', 'max:' . $answer->question->score],
        ]);

        // Simpan nilai terbaru untuk jawaban tersebut.
        $answer->update([
            'score' => $request->score,
        ]);

        // Hitung ulang total skor percobaan berdasarkan seluruh jawaban.
        $totalScore = $answer->attempt->answers()
            ->whereHas('question')
            ->sum('score');

        // Simpan total skor baru pada entitas percobaan.
        $answer->attempt->update([
            'total_score' => $totalScore,
        ]);

        return redirect()->back()->with('success', 'Nilai berhasil diperbarui');
    }
}
