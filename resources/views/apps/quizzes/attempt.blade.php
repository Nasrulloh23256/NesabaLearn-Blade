{{-- Halaman pengerjaan quiz lengkap dengan timer, autosave, dan navigasi soal. --}}
@extends('layouts.app')

@push('scripts')
{{-- Script interaktif untuk logika pengerjaan quiz. --}}
<script>
    // Inisialisasi store Alpine.js untuk logika quiz.
    document.addEventListener('alpine:init', () => {
        Alpine.data('quiz', () => ({
            currentQuestionIndex: 0,
            answers: {},
            startTime: {{ strtotime($quizAttempt->started_at) }} * 1000,
            endTime: {{ strtotime($quizAttempt->started_at . ' + ' . $quiz->time_limit . ' minutes') }} * 1000,
            timeLeft: 0,
            timer: null,
            questions: {{ Js::from($quiz->questions) }},
            quizAttempt: {{ Js::from($quizAttempt) }},
            
            init() {
            this.timer = setInterval(() => {
                const now = new Date().getTime();
                this.timeLeft = Math.max(0, Math.floor((this.endTime - now) / 1000));
                
                if (this.timeLeft > 0) {
                    this.saveProgress();
                } else {
                    clearInterval(this.timer);
                    this.submitQuiz(true);
                }
            }, 1000);

            window.addEventListener('beforeunload', () => {
                if (this.timer) {
                    clearInterval(this.timer);
                }
                this.saveProgress();
            });
        },

        formatTime() {
            const minutes = Math.floor(this.timeLeft / 60);
            const seconds = Math.floor(this.timeLeft % 60);
            return `${minutes} menit ${seconds} detik`;
        },

        nextQuestion() {
            if (this.currentQuestionIndex < this.questions.length - 1) {
                this.currentQuestionIndex++;
            }
        },

        previousQuestion() {
            if (this.currentQuestionIndex > 0) {
                this.currentQuestionIndex--;
            }
        },

        selectOption(questionId, optionId) {
            if (!this.answers[questionId]) {
                this.answers[questionId] = [];
            }

            const index = this.answers[questionId].indexOf(optionId);
            if (index > -1) {
                this.answers[questionId].splice(index, 1);
            } else {
                this.answers[questionId].push(optionId);
            }
        },

        isSelected(questionId, optionId) {
            return this.answers[questionId]?.includes(optionId) || false;
        },

        async saveProgress() {
            try {
                await fetch('{{ route("meetings.quizzes.attempt.save", [$meeting->id, $quiz->id]) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        answers: Object.entries(this.answers).map(([quiz_question_id, answer]) => {
                            const question = this.questions.find(q => q.id === parseInt(quiz_question_id));
                            return {
                                quiz_question_id: parseInt(quiz_question_id),
                                selected_options: question.type === 'multiple_choice' ? answer : [],
                                essay_answer: question.type === 'essay' ? answer : null
                            };
                        })
                    })
                });
            } catch (error) {
                console.error('Error saving progress:', error);
            }
        },

        async submitQuiz(autoSubmit = false) {
            if (!autoSubmit && !confirm('Apakah Anda yakin ingin mengirimkan quiz ini?')) {
                return;
            }

            try {
                const response = await fetch('{{ route("meetings.quizzes.attempt.submit", [$meeting->id, $quiz->id]) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        answers: Object.entries(this.answers).map(([quiz_question_id, answer]) => {
                            const question = this.questions.find(q => q.id === parseInt(quiz_question_id));
                            return {
                                quiz_question_id: parseInt(quiz_question_id),
                                selected_options: question.type === 'multiple_choice' ? answer : [],
                                essay_answer: question.type === 'essay' ? answer : null
                            };
                        })
                    })
                });

                const result = await response.json();
                window.location.href = result.redirect_url;
            } catch (error) {
                console.error('Error submitting quiz:', error);
            }
        }
        }));
    });
</script>
@endpush

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto" x-data="quiz">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => 'Detail Pertemuan', 'url' => route('meetings.show', $meeting->id)], ['name' => 'Quiz']]" />

        {{-- page header --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">{{ $quiz->title }}</h1>
                <p class="text-sm text-slate-500">{{ $quiz->description }}</p>
            </div>

            {{-- right: timer --}}
            <div class="text-center">
                <div class="text-sm font-medium text-slate-500 mb-1">Sisa Waktu</div>
                <div class="text-2xl font-bold text-[var(--color-primary-dark)]" x-text="formatTime()"></div>
            </div>
        </div>

        {{-- quiz content --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <template x-for="(question, index) in questions" :key="question.id">
                    <div x-show="currentQuestionIndex === index" class="space-y-6">
                        <div>
                            <h3 class="text-lg font-medium text-[var(--color-primary-dark)] mb-4" x-text="`${index + 1}. ${question.question}`"></h3>
                            <div class="space-y-4">
                                <template x-if="question.type === 'multiple_choice'">
                                    <div class="space-y-4">
                                        <template x-for="option in question.options" :key="option.id">
                                            <div class="flex items-center">
                                                <input type="radio"
                                                    :id="`option-${option.id}`"
                                                    :name="`question-${question.id}`"
                                                    :checked="isSelected(question.id, option.id)"
                                                    @click="answers[question.id] = [option.id]"
                                                    class="h-4 w-4 border-slate-300 text-[var(--color-accent)] focus:ring-[var(--color-accent)]">
                                                <label :for="`option-${option.id}`" class="ml-3 block text-sm font-medium text-slate-700" x-text="option.option"></label>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                                <template x-if="question.type === 'essay'">
                                    <div>
                                        <textarea
                                            :id="`answer-${question.id}`"
                                            x-model="answers[question.id]"
                                            rows="4"
                                            class="block w-full rounded-lg border-0 p-2 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-[var(--color-accent)] sm:text-sm sm:leading-6"
                                            placeholder="Tulis jawaban Anda di sini..."></textarea>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- navigation buttons --}}
                <div class="flex justify-between items-center mt-8">
                    <button type="button"
                        @click="previousQuestion"
                        :disabled="currentQuestionIndex === 0"
                        :class="{'opacity-50 cursor-not-allowed': currentQuestionIndex === 0}"
                        class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z" clip-rule="evenodd" />
                        </svg>
                        Sebelumnya
                    </button>

                    <button type="button"
                        @click="nextQuestion"
                        x-show="currentQuestionIndex < questions.length - 1"
                        class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                        Selanjutnya
                        <svg class="ml-1.5 -mr-0.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <button type="button"
                        @click="submitQuiz(false)"
                        x-show="currentQuestionIndex === questions.length - 1"
                        class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                        </svg>
                        Kirim Quiz
                    </button>
                </div>
            </div>
        </div>

        {{-- question navigation --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200">
            <div class="p-6">
                <h3 class="text-sm font-medium text-[var(--color-primary-dark)] mb-4">Navigasi Soal</h3>
                <div class="grid grid-cols-10 gap-2 w-fit">
                    <template x-for="(question, index) in questions" :key="question.id">
                        <button type="button"
                            @click="currentQuestionIndex = index"
                            :class="{
                                'bg-[var(--color-accent)] text-white': currentQuestionIndex === index,
                                'bg-slate-100 text-slate-600 hover:bg-slate-200': currentQuestionIndex !== index,
                                'ring-2 ring-[var(--color-accent)] ring-offset-2': question.type === 'multiple_choice' ? answers[question.id]?.length > 0 : answers[question.id]?.length
                            }"
                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-sm font-medium focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]" 
                            x-text="index + 1"></button>
                    </template>
                </div>
            </div>
        </div>
    </div>
@endsection
