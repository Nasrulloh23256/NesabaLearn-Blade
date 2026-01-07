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
                            <span class="ml-4 text-sm font-medium text-slate-500">Riwayat Attempt</span>
                        </div>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-lg font-semibold text-[var(--color-primary-dark)]">Riwayat Quiz Attempt</h2>
                </div>

                @if ($attempts->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead>
                                <tr>
                                    <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-[var(--color-primary-dark)] sm:pl-6">No.</th>
                                    <th class="px-3 py-3.5 text-left text-sm font-semibold text-[var(--color-primary-dark)]">Waktu Mulai</th>
                                    <th class="px-3 py-3.5 text-left text-sm font-semibold text-[var(--color-primary-dark)]">Waktu Selesai</th>
                                    <th class="px-3 py-3.5 text-left text-sm font-semibold text-[var(--color-primary-dark)]">Skor</th>
                                    <th class="px-3 py-3.5 text-left text-sm font-semibold text-[var(--color-primary-dark)]">Status</th>
                                    <th class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">Aksi</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                @foreach ($attempts as $index => $attempt)
                                    <tr>
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-[var(--color-primary-dark)] sm:pl-6">{{ $index + 1 }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $attempt->created_at->format('d M Y H:i') }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $attempt->submitted_at ? Carbon\Carbon::parse($attempt->submitted_at)->format('d M Y H:i') : '-' }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $attempt->total_score }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">
                                            @if ($attempt->submitted_at)
                                                <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Selesai</span>
                                            @else
                                                <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-700 ring-1 ring-inset ring-yellow-600/20">Dalam Pengerjaan</span>
                                            @endif
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="{{ route('meetings.quizzes.attempts.detail', [$meeting->id, $quiz->id, $attempt->id]) }}"
                                                class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M10 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" />
                                                    <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 010-1.186A10.004 10.004 0 0110 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0110 17c-4.257 0-7.893-2.66-9.336-6.41zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                                </svg>
                                                Detail
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-sm text-slate-500">Belum ada attempt untuk quiz ini.</p>
                @endif
            </div>
        </div>
    </div>
@endsection