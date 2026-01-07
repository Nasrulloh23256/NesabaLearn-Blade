@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8">
            <nav class="flex" aria-label="Breadcrumb">
                <ol role="list" class="flex items-center space-x-4">
                    <li>
                        <div>
                            <a href="{{ route('meetings.show', $meeting->id) }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">{{ $meeting->title }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="h-5 w-5 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                            <a href="{{ route('meetings.quizzes.show', [$meeting->id, $quiz->id]) }}" class="ml-4 text-sm font-medium text-slate-500 hover:text-slate-700">{{ $quiz->title }}</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="h-5 w-5 flex-shrink-0 text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                            </svg>
                            <span class="ml-4 text-sm font-medium text-slate-500">Detail Attempt</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-[var(--color-primary-dark)]">Detail Quiz Attempt</h2>
                    <div class="flex items-center space-x-4">
                        <div class="text-sm text-slate-500">
                            <span class="font-medium">Waktu Mulai:</span> {{ $attempt->created_at->format('d M Y H:i') }}
                        </div>
                        <div class="text-sm text-slate-500">
                            <span class="font-medium">Waktu Selesai:</span> {{ $attempt->submitted_at ? Carbon\Carbon::parse($attempt->submitted_at)->format('d M Y H:i') : '-' }}
                        </div>
                        <div class="text-sm text-slate-500">
                            <span class="font-medium">Skor:</span> {{ $attempt->total_score }}
                        </div>
                    </div>
                </div>

                <div class="space-y-8">
                    @foreach ($attempt->answers as $index => $answer)
                        <div class="bg-slate-50 rounded-xl p-6">
                            <div class="mb-4">
                                <h3 class="text-base font-medium text-[var(--color-primary-dark)]">Soal {{ $index + 1 }}</h3>
                                <p class="mt-2 text-sm text-slate-600">{{ $answer->question->question }}</p>
                            </div>

                            @if ($answer->question->type === 'multiple_choice')
                                <div class="space-y-4">
                                    @foreach ($answer->question->options as $option)
                                        <div class="flex items-center">
                                            <div class="@if($option->is_correct) text-green-600 @elseif($answer->question_option_id === $option->id && !$option->is_correct) text-red-600 @else text-slate-600 @endif">
                                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    @if($option->is_correct)
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                                    @elseif($answer->question_option_id === $option->id && !$option->is_correct)
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                                    @else
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm0-1.5a6.5 6.5 0 100-13 6.5 6.5 0 000 13z" clip-rule="evenodd" />
                                                    @endif
                                                </svg>
                                            </div>
                                            <label class="ml-3 text-sm @if($option->is_correct) text-green-600 font-medium @elseif($answer->question_option_id === $option->id && !$option->is_correct) text-red-600 font-medium @else text-slate-600 @endif">
                                                {{ $option->option }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4">
                                    <p class="text-sm text-slate-500">
                                        <span class="font-medium">Skor:</span> {{ $answer->score }}
                                    </p>
                                </div>
                            @else
                                <div class="space-y-4">
                                    <div class="rounded-lg bg-white p-4 border border-slate-200">
                                        <p class="text-sm text-slate-600">{{ $answer->answer }}</p>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <p class="text-sm text-slate-500">
                                            <span class="font-medium">Skor:</span> {{ $answer->score }}
                                        </p>
                                        @can('update', \App\Models\QuizAttempt::class)
                                            <button type="button" 
                                                onclick="updateScore({{ $answer->id }}, {{ $answer->question->score }})" 
                                                class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                                                    <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                                                </svg>
                                                Update Nilai
                                            </button>
                                        @endcan
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Update Score --}}
    <div id="updateScoreModal" class="hidden fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50">
        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-xl max-w-md w-full">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-[var(--color-primary-dark)] mb-4">Update Nilai</h3>
                    <form id="updateScoreForm" action="" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-6">
                            <label for="score" class="block text-sm font-medium text-slate-700 mb-2">Nilai</label>
                            <input type="number" name="score" id="score" min="0" step="1"
                                class="block w-full rounded-xl border-0 py-2 px-4 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-[var(--color-primary)] sm:text-sm sm:leading-6"
                                required>
                            <p class="mt-2 text-sm text-slate-500" id="maxScoreText"></p>
                        </div>
                        <div class="flex items-center justify-end space-x-4">
                            <button type="button" onclick="closeUpdateScoreModal()"
                                class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                Batal
                            </button>
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-[var(--color-primary-dark)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-primary-dark)] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-primary)]">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function updateScore(answerId, maxScore) {
            const modal = document.getElementById('updateScoreModal');
            const form = document.getElementById('updateScoreForm');
            const scoreInput = document.getElementById('score');
            const maxScoreText = document.getElementById('maxScoreText');

            // Set form action
            form.action = `/quiz-answers/${answerId}/update-score`;

            // Set max score text and input max value
            maxScoreText.textContent = `Nilai maksimal: ${maxScore}`;
            scoreInput.max = maxScore;

            // Show modal
            modal.classList.remove('hidden');
        }

        function closeUpdateScoreModal() {
            const modal = document.getElementById('updateScoreModal');
            modal.classList.add('hidden');
        }
    </script>
    @endpush
@endsection