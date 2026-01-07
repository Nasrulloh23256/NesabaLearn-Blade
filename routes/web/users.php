<?php

use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Hanya bisa diakses oleh pengguna yang telah login.
    // Rute pengelolaan profil pribadi.
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::get('/password', [UserController::class, 'changePassword'])->name('profile.password.edit');
    Route::put('/password', [UserController::class, 'updatePassword'])->name('profile.password.update');

    // Chatbot AI berbasis Gemini.
    Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/chatbot', [ChatbotController::class, 'ask'])->name('chatbot.ask');
    Route::post('/chatbot/conversations', [ChatbotController::class, 'storeConversation'])->name('chatbot.conversations.store');
    Route::patch('/chatbot/conversations/{conversation}', [ChatbotController::class, 'updateConversation'])->name('chatbot.conversations.update');
    Route::delete('/chatbot/conversations/{conversation}', [ChatbotController::class, 'destroyConversation'])->name('chatbot.conversations.destroy');

    // Rute CRUD pengguna untuk admin.
    Route::resource('users', UserController::class);
});
