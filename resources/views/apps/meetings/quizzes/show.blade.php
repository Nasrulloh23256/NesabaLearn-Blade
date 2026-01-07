@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => 'Detail Pertemuan', 'url' => route('meetings.show', $meeting->id)], ['name' => 'Detail Quiz']]" />

        {{-- page header --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">{{ $quiz->title }}</h1>
                <p class="text-sm text-slate-500">{{ $quiz->description }}</p>
            </div>

            {{-- right: actions --}}
            @can('update', $quiz)
                <div class="grid grid-flow-col sm:auto-cols-max justify-start sm:justify-end gap-2">
                    <a href="{{ route('meetings.quizzes.edit', [$meeting, $quiz]) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                            <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                        </svg>
                        Edit Quiz
                    </a>
                </div>
            @endcan
        </div>

        {{-- quiz info --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <div class="flex gap-4">
                    <div>
                        <h4 class="font-medium mb-1">Nilai Minimum</h4>
                        <p class="text-gray-600">{{ $quiz->minimum_score }}</p>
                    </div>
                    <div>
                        <h4 class="font-medium mb-1">Batas Waktu</h4>
                        <p class="text-gray-600">{{ $quiz->time_limit }} menit</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- quiz questions --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-[var(--color-primary-dark)] mb-4">Pertanyaan</h2>
                <div class="space-y-6">
                    @foreach ($quiz->questions as $question)
                        <div class="border border-slate-200 rounded-lg p-4">
                            <div class="flex justify-between items-start mb-4">
                                <div class="flex-1">
                                    <p class="font-medium mb-2">{{ $question->question }}</p>
                                    <p class="text-sm text-gray-500">Nilai: {{ $question->score }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-semibold rounded {{ $question->type === 'multiple_choice' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $question->type === 'multiple_choice' ? 'Pilihan Ganda' : 'Benar/Salah' }}
                                </span>
                            </div>

                            <div class="space-y-2">
                                @foreach ($question->options as $option)
                                    <div class="flex items-center gap-2 p-2 rounded {{ $option->is_correct ? 'bg-green-50' : '' }}">
                                        <div class="w-4 h-4 flex-shrink-0">
                                            @if ($option->is_correct)
                                                <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                        </div>
                                        <span class="{{ $option->is_correct ? 'font-medium text-green-900' : 'text-gray-700' }}">{{ $option->option }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection