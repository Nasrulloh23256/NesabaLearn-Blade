<?php

namespace App\Http\Controllers;

use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Menangani interaksi chatbot AI berbasis Gemini.
 */
class ChatbotController extends Controller
{
    /**
     * Tampilkan halaman chatbot dengan daftar percakapan.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $conversations = ChatbotConversation::where('user_id', $user->id)
            ->latest('updated_at')
            ->get();

        $conversationId = (int) $request->query('conversation');
        $activeConversation = null;

        if ($conversationId) {
            $activeConversation = $conversations->firstWhere('id', $conversationId);
        }

        if (!$activeConversation && $conversations->isNotEmpty()) {
            $activeConversation = $conversations->first();
        }

        $messages = $activeConversation
            ? $activeConversation->messages()->orderBy('created_at')->get()
            : collect();

        return view('apps.chatbot.index', [
            'conversations' => $conversations,
            'activeConversation' => $activeConversation,
            'messages' => $messages,
        ]);
    }

    /**
     * Membuat percakapan baru dan mengarahkannya ke halaman utama.
     */
    public function storeConversation(Request $request)
    {
        $conversation = ChatbotConversation::create([
            'user_id' => $request->user()->id,
            'title' => 'Percakapan Baru',
        ]);

        return redirect()->route('chatbot.index', ['conversation' => $conversation->id]);
    }

    /**
     * Perbarui judul percakapan.
     */
    public function updateConversation(Request $request, ChatbotConversation $conversation)
    {
        abort_if($conversation->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
        ]);

        $title = Str::of($validated['title'])->squish();

        $conversation->update([
            'title' => (string) $title,
        ]);

        return redirect()
            ->route('chatbot.index', ['conversation' => $conversation->id])
            ->with('status', 'Percakapan diperbarui.');
    }

    /**
     * Hapus percakapan tertentu beserta pesan-pesannya.
     */
    public function destroyConversation(Request $request, ChatbotConversation $conversation)
    {
        abort_if($conversation->user_id !== $request->user()->id, 403);

        $conversation->delete();

        return redirect()
            ->route('chatbot.index')
            ->with('status', 'Percakapan berhasil dihapus.');
    }

    /**
     * Kirim pertanyaan pengguna ke layanan Gemini dan simpan riwayatnya.
     */
    public function ask(Request $request)
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
            'conversation_id' => ['nullable', 'integer', 'exists:chatbot_conversations,id'],
        ]);

        $user = $request->user();

        $conversation = isset($validated['conversation_id'])
            ? ChatbotConversation::where('id', $validated['conversation_id'])
                ->where('user_id', $user->id)
                ->firstOrFail()
            : ChatbotConversation::create([
                'user_id' => $user->id,
                'title' => 'Percakapan Baru',
            ]);

        $apiKey = config('services.gemini.key');
        $model = config('services.gemini.model', 'gemini-1.5-flash-latest');

        if (blank($apiKey)) {
            return back()
                ->withErrors(['api' => 'GEMINI_API_KEY belum dikonfigurasi.'])
                ->withInput();
        }

        $question = $validated['question'];

        $conversation->messages()->create([
            'role' => 'user',
            'message' => $question,
        ]);

        if ($conversation->title === 'Percakapan Baru') {
            $conversation->update([
                'title' => $this->generateConversationTitle($question),
            ]);
        }

        $conversation->refresh();

        try {
            $response = Http::retry(2, 500)
                ->timeout(45)
                ->acceptJson()
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                    'systemInstruction' => [
                        'parts' => [[
                            'text' => $this->systemPrompt(),
                        ]],
                    ],
                    'contents' => $this->buildContents($conversation),
                ]);

            if ($response->failed()) {
                $message = data_get($response->json(), 'error.message', 'Permintaan ke layanan Gemini gagal.');
                throw new \RuntimeException($message);
            }

            $answer = data_get($response->json(), 'candidates.0.content.parts.0.text');

            if (blank($answer)) {
                $answer = 'Maaf, saya belum bisa menemukan jawaban. Silakan ajukan pertanyaan lain.';
            }

            $conversation->messages()->create([
                'role' => 'assistant',
                'message' => $answer,
            ]);

            $conversation->touch();
        } catch (\Throwable $th) {
            return redirect()
                ->route('chatbot.index', ['conversation' => $conversation->id])
                ->withErrors(['api' => 'Gagal memproses pertanyaan: ' . $th->getMessage()]);
        }

        return redirect()->route('chatbot.index', ['conversation' => $conversation->id]);
    }

    /**
     * Sistem prompt agar chatbot fokus pada artikel, jurnal, dan proses OJS.
     */
    protected function systemPrompt(): string
    {
        return <<<PROMPT
Anda adalah asisten digital NesabaLearn yang membantu pengguna memahami artikel pembelajaran, jurnal ilmiah, serta proses OJS (Open Journal Systems).
Fokuskan jawaban pada panduan teknis penulisan jurnal/artikel, struktur naskah, etika sitasi, dan langkah operasional di OJS NesabaLearn.
Jawab dengan bahasa Indonesia formal namun ramah, sertakan langkah terperinci bila dibutuhkan.
Jika informasi spesifik tidak tersedia, berikan saran umum yang relevan dan arahkan pengguna ke modul atau admin NesabaLearn.
PROMPT;
    }

    /**
     * Bentuk judul percakapan berdasarkan pertanyaan awal pengguna.
     */
    protected function generateConversationTitle(string $question): string
    {
        $cleanText = trim(preg_replace('/\s+/', ' ', $question));
        $cleanText = preg_replace('/[?!]+$/', '', $cleanText ?? '');

        $title = Str::of($cleanText)
            ->squish()
            ->words(12, '')
            ->trim();

        if ($title->isEmpty()) {
            return 'Percakapan Pengguna';
        }

        $limited = Str::limit($title, 60, '');

        return Str::ucfirst($limited);
    }

    /**
     * Ubah riwayat percakapan menjadi format konten untuk Gemini.
     */
    protected function buildContents(ChatbotConversation $conversation): array
    {
        return $conversation->messages()
            ->orderBy('created_at')
            ->get()
            ->map(function (ChatbotMessage $message) {
                return [
                    'role' => $message->role === 'assistant' ? 'model' : 'user',
                    'parts' => [[
                        'text' => $message->message,
                    ]],
                ];
            })
            ->toArray();
    }
}
