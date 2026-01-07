<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuestionOption;
use App\Http\Requests\StoreQuizRequest;
use App\Http\Requests\UpdateQuizRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Mengelola siklus hidup kuis yang terhubung dengan sebuah meeting.
 */
class QuizController extends Controller
{
    /**
     * Menampilkan daftar kuis. (Belum diimplementasikan)
     */
    public function index()
    {
        //
    }

    /**
     * Menampilkan form pembuatan kuis baru untuk meeting tertentu.
     */
    public function create(Meeting $meeting)
    {
        return view('apps.meetings.quizzes.create', compact('meeting'));
    }

    /**
     * Menyimpan kuis baru lengkap dengan pertanyaan dan opsi jawabannya.
     */
    public function store(StoreQuizRequest $request, Meeting $meeting)
    {

        try {
            DB::beginTransaction();

            // Simpan entitas kuis sebagai induk dari pertanyaan.
            $quiz = Quiz::create([
                'meeting_id' => $meeting->id,
                'title' => $request->title,
                'description' => $request->description,
                'minimum_score' => $request->minimum_score,
                'time_limit' => $request->time_limit,
            ]);

            // Iterasi setiap pertanyaan yang dikirim dari form.
            foreach ($request->questions as $questionData) {
                $question = QuizQuestion::create([
                    'quiz_id' => $quiz->id,
                    'question' => $questionData['question'],
                    'type' => $questionData['type'],
                    'score' => $questionData['score'],
                ]);

                // Tambahkan opsi jawaban bila tipe pertanyaan pilihan ganda.
                if ($questionData['type'] === 'multiple_choice') {
                    foreach ($questionData['options'] as $index => $optionData) {
                        QuestionOption::create([
                            'question_id' => $question->id,
                            'option' => $optionData['option'],
                            'is_correct' => $index == $questionData['correct_option'],
                        ]);
                    }
                }
            }

            DB::commit();

            return redirect()
                ->route('meetings.show', $meeting->id)
                ->with('success', 'Quiz berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat membuat quiz. Silakan coba lagi.');
        }
    }

    /**
     * Menampilkan detail kuis, dibatasi hanya untuk admin.
     */
    public function show(Meeting $meeting, Quiz $quiz)
    {
        if (Auth::user()->role != 'admin') {
            return redirect()->route('meetings.show', $meeting->id)->with([
                'error' => 'Anda tidak memiliki akses ke kuis ini.'
            ]);
        }
        
        return view('apps.meetings.quizzes.show', compact('meeting', 'quiz'));
    }

    /**
     * Menampilkan form pengeditan kuis beserta pertanyaannya.
     */
    public function edit(Meeting $meeting, Quiz $quiz)
    {
        $questions = $quiz->questions()->with('options')->get();

        return view('apps.meetings.quizzes.edit', compact('meeting', 'quiz', 'questions'));
    }

    /**
     * Memperbarui kuis beserta seluruh pertanyaan dan opsi yang terkait.
     */
    public function update(UpdateQuizRequest $request, Meeting $meeting, Quiz $quiz)
    {
        try {
            DB::beginTransaction();
            
            // Perbarui informasi kuis.
            $quiz->update([
                'title' => $request->title,
                'description' => $request->description,
                'minimum_score' => $request->minimum_score,
                'time_limit' => $request->time_limit,
            ]);
            
            // Hapus seluruh pertanyaan dan opsi lama agar digantikan versi terbaru.
            $quiz->questions()->each(function ($question) {
                $question->options()->delete();
            });
            $quiz->questions()->delete();
            
            // Buat ulang pertanyaan sesuai input terkini.
            foreach ($request->questions as $questionData) {
                $question = $quiz->questions()->create([
                    'question' => $questionData['question'],
                    'type' => $questionData['type'],
                    'score' => $questionData['score'],
                ]);
                
                // Buat opsi jawaban jika pertanyaan bertipe pilihan ganda.
                if ($questionData['type'] === 'multiple_choice' && isset($questionData['options'])) {
                    foreach ($questionData['options'] as $index => $optionData) {
                        $question->options()->create([
                            'option' => $optionData['option'],
                            'is_correct' => $index == $questionData['correct_option'],
                        ]);
                    }
                }
            }
            
            DB::commit();
            
            return redirect()
                ->route('meetings.show', $meeting->id)
                ->with('success', 'Quiz berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui quiz. Silakan coba lagi.');
        }
    }

    /**
     * Menghapus kuis berikut seluruh pertanyaan dan opsinya.
     */
    public function destroy(Meeting $meeting, Quiz $quiz)
    {
        try {
            DB::beginTransaction();
            
            // Hapus detail opsi dan pertanyaan sebelum kuis dihapus.
            $quiz->questions()->each(function ($question) {
                $question->options()->delete();
            });
            
            $quiz->questions()->delete();
            $quiz->delete();
            
            DB::commit();
            
            return redirect()
                ->route('meetings.show', $meeting->id)
                ->with('success', 'Quiz berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat menghapus quiz. Silakan coba lagi.');
        }
    }
}
