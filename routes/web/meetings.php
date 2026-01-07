<?php

use App\Http\Controllers\MeetingAttachmentController;
use App\Http\Controllers\MeetingAssignmentController;
use App\Http\Controllers\MeetingController;
use App\Http\Controllers\MeetingMaterialController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizAttemptController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Kumpulan rute yang hanya dapat diakses pengguna terautentikasi terkait fitur meeting.
    Route::resource('meetings', MeetingController::class);
    // Rute untuk pengelolaan lampiran meeting.
    Route::get('/meetings/{meeting}/{meetingAttachment}/download', [MeetingAttachmentController::class, 'download'])->name('meetings.attachments.download');
    Route::delete('/meetings/{meeting}/{meetingAttachment}', [MeetingAttachmentController::class, 'destroy'])->name('meetings.attachments.destroy');
    // Rute pengumpulan dan pengunduhan tugas meeting.
    Route::post('/meetings/{meeting}/assignments', [MeetingAssignmentController::class, 'store'])->name('meetings.assignments.store');
    Route::delete('/meetings/{meeting}/assignments/{assignment}', [MeetingAssignmentController::class, 'destroy'])->name('meetings.assignments.destroy');
    Route::get('/meetings/{meeting}/assignments/{assignment}/download', [MeetingAssignmentController::class, 'download'])->name('meetings.assignments.download');
    Route::get('/meetings/{meeting}/assignments/download-all', [MeetingAssignmentController::class, 'downloadAll'])->name('meetings.assignments.download-all');
    
    // Meeting Materials Routes
    Route::get('/meetings/{meeting}/materials/create', [MeetingMaterialController::class, 'create'])->name('meetings.materials.create');
    Route::post('/meetings/{meeting}/materials', [MeetingMaterialController::class, 'store'])->name('meetings.materials.store');
    Route::get('/meetings/{meeting}/materials/{material}/stream', [MeetingMaterialController::class, 'stream'])->name('meetings.materials.stream');
    Route::get('/meetings/{meeting}/materials/{material}', [MeetingMaterialController::class, 'show'])->name('meetings.materials.show');
    Route::get('/meetings/{meeting}/materials/{material}/edit', [MeetingMaterialController::class, 'edit'])->name('meetings.materials.edit');
    Route::put('/meetings/{meeting}/materials/{material}', [MeetingMaterialController::class, 'update'])->name('meetings.materials.update');
    Route::delete('/meetings/{meeting}/materials/{material}', [MeetingMaterialController::class, 'destroy'])->name('meetings.materials.destroy');

    // Meeting Quiz Routes
    Route::get('/meetings/{meeting}/quizzes/create', [QuizController::class, 'create'])->name('meetings.quizzes.create');
    Route::post('/meetings/{meeting}/quizzes', [QuizController::class, 'store'])->name('meetings.quizzes.store');
    Route::get('/meetings/{meeting}/quizzes/{quiz}', [QuizController::class, 'show'])->name('meetings.quizzes.show');
    Route::get('/meetings/{meeting}/quizzes/{quiz}/edit', [QuizController::class, 'edit'])->name('meetings.quizzes.edit');
    Route::put('/meetings/{meeting}/quizzes/{quiz}', [QuizController::class, 'update'])->name('meetings.quizzes.update');
    Route::delete('/meetings/{meeting}/quizzes/{quiz}', [QuizController::class, 'destroy'])->name('meetings.quizzes.destroy');

    // Quiz Attempt Routes
    Route::get('/meetings/{meeting}/quizzes/{quiz}/attempt/start', [QuizAttemptController::class, 'start'])->name('meetings.quizzes.attempt.start');
    Route::get('/meetings/{meeting}/quizzes/{quiz}/attempt/continue', [QuizAttemptController::class, 'continue'])->name('meetings.quizzes.attempt.continue');
    Route::get('/meetings/{meeting}/quizzes/{quiz}/attempt', [QuizAttemptController::class, 'show'])->name('meetings.quizzes.attempt.show');
    Route::post('/meetings/{meeting}/quizzes/{quiz}/attempt/submit', [QuizAttemptController::class, 'submit'])->name('meetings.quizzes.attempt.submit');
    Route::post('/meetings/{meeting}/quizzes/{quiz}/attempt/save', [QuizAttemptController::class, 'save'])->name('meetings.quizzes.attempt.save');
    Route::get('/meetings/{meeting}/quizzes/{quiz}/attempts', [QuizAttemptController::class, 'index'])->name('meetings.quizzes.attempts.index');
    Route::get('/meetings/{meeting}/quizzes/{quiz}/attempts/{attempt}', [QuizAttemptController::class, 'detail'])->name('meetings.quizzes.attempts.detail');
    Route::put('/quiz-answers/{answer}/update-score', [QuizAttemptController::class, 'updateScore'])->name('quiz-answers.update-score');
});
