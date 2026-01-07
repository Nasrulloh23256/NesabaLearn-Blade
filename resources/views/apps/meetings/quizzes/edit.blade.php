@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto" x-data="{
        questions: {{ json_encode($questions->map(function($question) {
            return [
                'id' => $question->id,
                'question' => $question->question,
                'type' => $question->type,
                'score' => $question->score,
                'options' => $question->options->map(function($option, $index) use ($question) {
                    return [
                        'id' => $option->id,
                        'option' => $option->option,
                        'is_correct' => $option->is_correct
                    ];
                })->values()->toArray()
            ];
        })->values()->toArray()) }},
        addQuestion() {
            this.questions.push({
                question: '',
                type: 'multiple_choice',
                score: 0,
                options: [
                    { option: '', is_correct: false },
                    { option: '', is_correct: false },
                    { option: '', is_correct: false },
                    { option: '', is_correct: false }
                ]
            });
        },
        removeQuestion(index) {
            this.questions.splice(index, 1);
        },
        addOption(questionIndex) {
            this.questions[questionIndex].options.push({ option: '', is_correct: false });
        },
        removeOption(questionIndex, optionIndex) {
            this.questions[questionIndex].options.splice(optionIndex, 1);
        },
        getCorrectOptionIndex(questionIndex) {
            const question = this.questions[questionIndex];
            return question.options.findIndex(option => option.is_correct);
        },
        setCorrectOption(questionIndex, optionIndex) {
            this.questions[questionIndex].options.forEach((option, index) => {
                option.is_correct = index === optionIndex;
            });
        }
    }">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => 'Detail Pertemuan', 'url' => route('meetings.show', $meeting->id)], ['name' => 'Edit Quiz']]" />

        {{-- page header --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">Edit Quiz</h1>
                <p class="text-sm text-slate-500">Halaman ini digunakan untuk mengedit quiz yang sudah ada.</p>
            </div>
        </div>

        <form action="{{ route('meetings.quizzes.update', [$meeting->id, $quiz->id]) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            {{-- quiz info --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200">
                <div class="p-6">
                    <h2 class="text-lg font-semibold text-[var(--color-primary-dark)] mb-4">Informasi Quiz</h2>
                    <div class="space-y-4">
                        <div>
                            <label for="title" class="block text-sm font-medium text-[var(--color-primary-dark)]">Judul Quiz</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $quiz->title) }}"
                                class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] sm:text-sm px-4 py-2"
                                placeholder="Masukkan judul quiz">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="description" class="block text-sm font-medium text-[var(--color-primary-dark)]">Deskripsi</label>
                            <textarea name="description" id="description" rows="3"
                                class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] sm:text-sm px-4 py-2"
                                placeholder="Masukkan deskripsi quiz">{{ old('description', $quiz->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="minimum_score" class="block text-sm font-medium text-[var(--color-primary-dark)]">Skor Minimum</label>
                                <input type="number" name="minimum_score" id="minimum_score" value="{{ old('minimum_score', $quiz->minimum_score) }}"
                                    class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] sm:text-sm px-4 py-2"
                                    placeholder="Masukkan skor minimum">
                                @error('minimum_score')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="time_limit" class="block text-sm font-medium text-[var(--color-primary-dark)]">Batas Waktu (menit)</label>
                                <input type="number" name="time_limit" id="time_limit" value="{{ old('time_limit', $quiz->time_limit) }}"
                                    class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] sm:text-sm px-4 py-2"
                                    placeholder="Masukkan batas waktu">
                                @error('time_limit')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- quiz questions --}}
            <div class="bg-white shadow-sm rounded-2xl border border-slate-200">
                <div class="p-6">
                    <div class="sm:flex sm:justify-between sm:items-center mb-4">
                        <h2 class="text-lg font-semibold text-[var(--color-primary-dark)]">Pertanyaan Quiz</h2>
                        <button type="button" @click="addQuestion"
                            class="mt-2 sm:mt-0 inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                            </svg>
                            Tambah Pertanyaan
                        </button>
                    </div>

                    <template x-if="questions.length === 0">
                        <p class="text-sm text-slate-500">Belum ada pertanyaan. Klik tombol "Tambah Pertanyaan" untuk menambahkan pertanyaan baru.</p>
                    </template>

                    <template x-for="(question, questionIndex) in questions" :key="questionIndex">
                        <div class="mt-4 p-4 border border-slate-200 rounded-xl">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-sm font-medium text-[var(--color-primary-dark)]">Pertanyaan #<span x-text="questionIndex + 1"></span></h3>
                                <button type="button" @click="removeQuestion(questionIndex)"
                                    class="text-red-600 hover:text-red-700">
                                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>

                            <!-- Hidden field for question ID if it exists -->
                            <input type="hidden" x-show="question.id" :name="'questions[' + questionIndex + '][id]'" x-model="question.id">

                            <div class="space-y-4">
                                <div>
                                    <label :for="'questions[' + questionIndex + '][question]'" class="block text-sm font-medium text-[var(--color-primary-dark)]">Pertanyaan</label>
                                    <input type="text" :name="'questions[' + questionIndex + '][question]'" x-model="question.question"
                                        class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] sm:text-sm px-4 py-2"
                                        placeholder="Masukkan pertanyaan">
                                </div>

                                <div>
                                    <label :for="'questions[' + questionIndex + '][type]'" class="block text-sm font-medium text-[var(--color-primary-dark)]">Tipe Pertanyaan</label>
                                    <select :name="'questions[' + questionIndex + '][type]'" x-model="question.type"
                                        class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] sm:text-sm px-4 py-2">
                                        <option value="multiple_choice">Pilihan Ganda</option>
                                        <option value="essay">Essay</option>
                                    </select>
                                </div>

                                <div>
                                    <label :for="'questions[' + questionIndex + '][score]'" class="block text-sm font-medium text-[var(--color-primary-dark)]">Skor</label>
                                    <input type="number" :name="'questions[' + questionIndex + '][score]'" x-model="question.score"
                                        class="mt-1 block w-full rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] sm:text-sm px-4 py-2"
                                        placeholder="Masukkan skor pertanyaan">
                                </div>

                                <template x-if="question.type === 'multiple_choice'">
                                    <div>
                                        <div class="flex justify-between items-center mb-2">
                                            <label class="block text-sm font-medium text-[var(--color-primary-dark)]">Pilihan Jawaban</label>
                                            <button type="button" @click="addOption(questionIndex)"
                                                class="text-sm text-[var(--color-accent)] hover:text-[var(--color-accent)]/90">
                                                + Tambah Pilihan
                                            </button>
                                        </div>

                                        <template x-for="(option, optionIndex) in question.options" :key="optionIndex">
                                            <div class="flex items-center gap-2 mt-2">
                                                <!-- Hidden field for option ID if it exists -->
                                                <input type="hidden" x-show="option.id" :name="'questions[' + questionIndex + '][options][' + optionIndex + '][id]'" x-model="option.id">
                                                
                                                <input type="text" :name="'questions[' + questionIndex + '][options][' + optionIndex + '][option]'" x-model="option.option"
                                                    class="block w-full rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] sm:text-sm px-4 py-2"
                                                    placeholder="Masukkan pilihan jawaban">
                                                <div class="flex items-center gap-2">
                                                    <label class="inline-flex items-center">
                                                        <input type="radio" :name="'questions[' + questionIndex + '][correct_option]'" :value="optionIndex"
                                                            :checked="option.is_correct"
                                                            @change="setCorrectOption(questionIndex, optionIndex)"
                                                            class="rounded-full border-slate-300 text-[var(--color-accent)] focus:ring-[var(--color-accent)]">
                                                        <span class="ml-2 text-sm text-slate-500">Benar</span>
                                                    </label>
                                                    <button type="button" @click="removeOption(questionIndex, optionIndex)"
                                                        class="text-red-600 hover:text-red-700">
                                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                            <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- form actions --}}
            <div class="flex justify-end gap-3">
                <a href="{{ route('meetings.show', $meeting->id) }}"
                    class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                    Update Quiz
                </button>
            </div>
        </form>
    </div>
@endsection