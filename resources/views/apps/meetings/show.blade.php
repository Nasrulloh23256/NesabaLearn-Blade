{{-- Detail meeting beserta materi, lampiran, tugas, dan kuis terkait. --}}
@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => 'Detail Pertemuan']]" />

        {{-- Header halaman detail meeting. --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">Detail Pertemuan</h1>
                <p class="text-sm text-slate-500">Halaman ini menampilkan informasi lengkap tentang pertemuan, termasuk waktu pelaksanaan, tautan meeting, dan lampiran yang tersedia.</p>
            </div>

            {{-- right: actions --}}
            @can('update', $meeting)
                <div class="grid grid-flow-col sm:auto-cols-max justify-start sm:justify-end gap-2">
                    <a href="{{ route('meetings.edit', $meeting->id) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                            <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                        </svg>
                        Edit Meeting
                    </a>
                </div>
            @endcan
        </div>

        {{-- Informasi dasar meeting. --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-[var(--color-primary-dark)] mb-4">Informasi Meeting</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-[var(--color-primary-dark)]">Judul Pertemuan</dt>
                        <dd class="mt-1 text-slate-500">{{ $meeting->title }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-[var(--color-primary-dark)]">Deskripsi</dt>
                        <dd class="mt-1 text-slate-500">{{ $meeting->description }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-[var(--color-primary-dark)]">Tanggal Meeting</dt>
                        <dd class="mt-1 text-slate-500">{{ Carbon\Carbon::parse($meeting->meeting_date)->format('D, d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-[var(--color-primary-dark)]">Waktu Meeting</dt>
                        <dd class="mt-1 text-slate-500">{{ $meeting->start_time }} - {{ $meeting->end_time }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-medium text-[var(--color-primary-dark)]">Link Meeting</dt>
                        <dd class="mt-1">
                            <a href="{{ $meeting->meeting_url }}" target="_blank" class="text-[var(--color-accent)] hover:text-[var(--color-accent)]/90">{{ $meeting->meeting_url }}</a>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Daftar lampiran meeting yang dapat diunduh. --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-[var(--color-primary-dark)] mb-4">Lampiran Meeting</h2>
                @if ($meeting->attachments->count() > 0)
                    <ul class="divide-y divide-slate-200">
                        @foreach ($meeting->attachments as $attachment)
                            <li class="py-3 flex items-center justify-between">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm2.25 8.5a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5zm0 3a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5z" clip-rule="evenodd" />
                                    </svg>
                                    <span class="ml-2 text-sm text-[var(--color-primary-dark)]">{{ $attachment->title }}</span>
                                </div>
                                <a href="{{ route('meetings.attachments.download', [$meeting->id, $attachment->id]) }}"
                                    class="inline-flex items-center justify-center rounded-xl bg-slate-100 w-8 h-8 text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200" title="Download">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M10.75 2.75a.75.75 0 00-1.5 0v8.614L6.295 8.235a.75.75 0 10-1.09 1.03l4.25 4.5a.75.75 0 001.09 0l4.25-4.5a.75.75 0 00-1.09-1.03l-2.955 3.129V2.75z" />
                                        <path d="M3.5 12.75a.75.75 0 00-1.5 0v2.5A2.75 2.75 0 004.75 18h10.5A2.75 2.75 0 0018 15.25v-2.5a.75.75 0 00-1.5 0v2.5c0 .69-.56 1.25-1.25 1.25H4.75c-.69 0-1.25-.56-1.25-1.25v-2.5z" />
                                    </svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500">Tidak ada lampiran untuk meeting ini.</p>
                @endif
            </div>
        </div>

        {{-- Daftar materi pendukung meeting. --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <div class="sm:flex sm:justify-between sm:items-center mb-4">
                    <h2 class="text-lg font-semibold text-[var(--color-primary-dark)]">Materi Meeting</h2>
                    @can('create', \App\Models\MeetingMaterial::class)
                        <a href="{{ route('meetings.materials.create', $meeting->id) }}"
                            class="mt-2 sm:mt-0 inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                            </svg>
                            Tambah Materi
                        </a>
                    @endcan
                </div>
                @if ($meeting->materials->count() > 0)
                    <ul class="divide-y divide-slate-200">
                        @foreach ($meeting->materials as $material)
                            <li class="py-3 flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-medium text-[var(--color-primary-dark)] mb-1">{{ $material->name }}</h3>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="inline-flex items-center rounded-md bg-slate-50 px-2 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/10">
                                            {{ $material->type === 'content' ? 'Konten' : 'Video' }}
                                        </span>
                                    </div>
                                    @if ($material->type === 'content')
                                        <div class="prose prose-sm max-w-none text-slate-500 line-clamp-2">
                                            {!! strip_tags($material->content) !!}
                                        </div>
                                    @else
                                        <div class="text-sm text-slate-500">
                                            Video Materi
                                        </div>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('meetings.materials.show', [$meeting->id, $material->id]) }}"
                                        class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" />
                                            <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 010-1.186A10.004 10.004 0 0110 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0110 17c-4.257 0-7.893-2.66-9.336-6.41zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                        </svg>
                                        Lihat
                                    </a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500">Belum ada quiz untuk meeting ini.</p>
                @endif
            </div>
        </div>

        {{-- meeting attendance --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <div class="sm:flex sm:justify-between sm:items-center mb-4">
                    <h2 class="text-lg font-semibold text-[var(--color-primary-dark)]">Absensi Meeting</h2>
                    @can('create', \App\Models\Attendance::class)
                        @if (!$meeting->attendances()->where('user_id', auth()->id())->exists())
                            <form action="{{ route('meetings.attendances.store', $meeting->id) }}" method="POST" class="mt-2 sm:mt-0">
                                @csrf
                                <button type="submit" class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                    </svg>
                                    Absen Meeting
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>
                @if ($meeting->attendances->count() > 0)
                    <ul class="divide-y divide-slate-200">
                        @foreach ($meeting->attendances as $attendance)
                            <li class="py-3 flex items-center justify-between">
                                <div class="flex items-center">
                                    <img src="{{ optional($attendance->user)->photo_url ?? asset('assets/images/placeholder/default-avatar.png') }}" alt="{{ optional($attendance->user)->name }}" class="h-8 w-8 rounded-full">
                                    <span class="ml-2 text-sm text-[var(--color-primary-dark)]">{{ optional($attendance->user)->name }}</span>
                                </div>
                                <span class="text-sm text-slate-500">{{ Carbon\Carbon::parse($attendance->datetime)->format('D, d M Y H:i') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500">Belum ada yang absen di meeting ini.</p>
                @endif
            </div>
        </div>

        @php
            $authUser = auth()->user();
            $isAdmin = $authUser && $authUser->role === 'admin';
            $displayAssignments = $isAdmin ? $assignments : $userAssignments;
            $latestUserAssignment = $userAssignments->first();
        @endphp

        {{-- Manajemen tugas peserta untuk meeting ini. --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6 space-y-6">
                <div class="sm:flex sm:justify-between sm:items-start gap-4">
                    <div class="space-y-1">
                        <h2 class="text-lg font-semibold text-[var(--color-primary-dark)]">Meeting Assignment</h2>
                        <p class="text-sm text-slate-500">
                            Kumpulkan tugas pertemuan dalam bentuk file (PDF, Word, PPT, ZIP, video, dll) agar mentor dapat melakukan penilaian.
                        </p>
                    </div>
                </div>

                @if ($authUser && $authUser->role === 'user')
                    <div class="rounded-2xl border border-slate-100 bg-slate-50/60 p-5">
                        <form action="{{ route('meetings.assignments.store', $meeting->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label for="description" class="block text-sm font-medium text-[var(--color-primary-dark)]">Deskripsi Tugas (opsional)</label>
                                <textarea id="description" name="description" rows="3" class="mt-1 block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 shadow-sm focus:border-[var(--color-accent)] focus:outline-none focus:ring-2 focus:ring-[var(--color-accent)]/40">{{ old('description', optional($latestUserAssignment)->description) }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="file" class="block text-sm font-medium text-[var(--color-primary-dark)]">Unggah File Tugas</label>
                                <input id="file" name="file" type="file" class="mt-1 block w-full rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm text-slate-600 shadow-sm focus:border-[var(--color-accent)] focus:outline-none focus:ring-2 focus:ring-[var(--color-accent)]/40" required>
                                <p class="mt-1 text-xs text-slate-400">Maksimal 200MB. Format: pdf, doc/docx, ppt/pptx, zip/rar, mp4, mov, mkv, mp3, wav, jpg, png, dan sejenisnya.</p>
                                @error('file')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            @if ($latestUserAssignment)
                                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600">
                                    <p class="font-medium text-[var(--color-primary-dark)]">Pengumpulan terakhir</p>
                                    <p class="mt-1 text-xs text-slate-400">{{ $latestUserAssignment->submitted_at?->format('d M Y H:i') }}</p>
                                    <p class="mt-2 text-sm">{{ $latestUserAssignment->original_name }}</p>
                                    @if ($latestUserAssignment->description)
                                        <p class="mt-2 text-sm text-slate-500">Catatan: {{ $latestUserAssignment->description }}</p>
                                    @endif
                                    <div class="mt-3 flex flex-wrap items-center gap-2">
                                        <a href="{{ route('meetings.assignments.download', [$meeting->id, $latestUserAssignment->id]) }}" class="inline-flex items-center gap-2 rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M3 16.5A1.5 1.5 0 014.5 15h11a1.5 1.5 0 110 3h-11A1.5 1.5 0 013 16.5z" />
                                                <path d="M10 2a.75.75 0 01.75.75v7.69l2.22-2.22a.75.75 0 111.06 1.06l-3.5 3.5a.75.75 0 01-1.06 0l-3.5-3.5a.75.75 0 111.06-1.06l2.22 2.22V2.75A.75.75 0 0110 2z" />
                                            </svg>
                                            Download pengumpulan
                                        </a>
                                        <button type="submit"
                                            form="delete-assignment-{{ $latestUserAssignment->id }}"
                                            class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:brightness-95 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1A3D63]"
                                            style="background-color:#1A3D63;"
                                            onclick="return confirm('Hapus tugas yang sudah dikumpulkan?')">
                                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.366-.446.915-.699 1.493-.699h.5c.58 0 1.13.253 1.495.7l.256.311h4.499a.75.75 0 010 1.5h-.305l-.746 10.459A2.25 2.25 0 0113.213 18H6.787a2.25 2.25 0 01-2.235-2.63L3.806 4.211H3.5a.75.75 0 010-1.5h4.757l.257-.312zM8.5 7.75a.75.75 0 00-1.5 0v6.5a.75.75 0 001.5 0v-6.5zm4.5 0a.75.75 0 00-1.5 0v6.5a.75.75 0 001.5 0v-6.5z" clip-rule="evenodd" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            @else
                                <p class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-500">Belum ada pengumpulan tugas.</p>
                            @endif
                            <button type="submit"
                                class="inline-flex justify-center items-center px-6 py-3 mt-4 rounded-full text-white text-sm font-semibold transition hover:brightness-90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1A3D63]"
                                style="background-color: #1A3D63; box-shadow: 0 18px 38px rgba(26, 61, 99, 0.35);">
                                Kumpulkan Tugas
                            </button>
                          </form>
                        @if ($latestUserAssignment)
                            <form id="delete-assignment-{{ $latestUserAssignment->id }}" action="{{ route('meetings.assignments.destroy', [$meeting->id, $latestUserAssignment->id]) }}" method="POST" class="hidden">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endif
                      </div>
                  @endif

                @if ($isAdmin)
                    <div class="space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <h3 class="text-base font-semibold text-[var(--color-primary-dark)]">Daftar Pengumpulan Tugas</h3>
                            @if ($displayAssignments->isNotEmpty())
                                <a href="{{ route('meetings.assignments.download-all', $meeting->id) }}"
                                    class="inline-flex items-center gap-2 rounded-xl px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:brightness-90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#1A3D63]"
                                    style="background-color:#1A3D63;">
                                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M3 16.5A1.5 1.5 0 014.5 15h11a1.5 1.5 0 110 3h-11A1.5 1.5 0 013 16.5z" />
                                        <path d="M10 2a.75.75 0 01.75.75v7.69l2.22-2.22a.75.75 0 111.06 1.06l-3.5 3.5a.75.75 0 01-1.06 0l-3.5-3.5a.75.75 0 111.06-1.06l2.22 2.22V2.75A.75.75 0 0110 2z" />
                                    </svg>
                                    Download Semua Tugas
                                </a>
                            @endif
                        </div>
                        @if ($displayAssignments->isNotEmpty())
                            <ul class="space-y-3">
                                @foreach ($displayAssignments as $assignment)
                                    <li class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-slate-50/70 p-4 sm:flex-row sm:items-center sm:justify-between">
                                        <div class="flex items-start gap-3">
                                            <img src="{{ optional($assignment->user)->photo_url ?? asset('assets/images/placeholder/default-avatar.png') }}" alt="{{ optional($assignment->user)->name }}" class="h-10 w-10 rounded-full object-cover">
                                            <div>
                                                <p class="text-sm font-semibold text-[var(--color-primary-dark)]">{{ optional($assignment->user)->name }}</p>
                                                <p class="text-xs text-slate-400">{{ $assignment->submitted_at?->format('d M Y H:i') }}</p>
                                                <p class="mt-2 text-sm text-slate-600">{{ $assignment->original_name }}</p>
                                                @if ($assignment->description)
                                                    <p class="mt-2 text-sm text-slate-500">{{ $assignment->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex items-center justify-end gap-3">
                                            @if ($assignment->file_size)
                                                <span class="text-xs text-slate-400">{{ number_format($assignment->file_size / 1048576, 2) }} MB</span>
                                            @endif
                                            <a href="{{ route('meetings.assignments.download', [$meeting->id, $assignment->id]) }}" class="inline-flex items-center gap-2 rounded-xl bg-[var(--color-accent)] px-3 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                                                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M3 16.5A1.5 1.5 0 014.5 15h11a1.5 1.5 0 110 3h-11A1.5 1.5 0 013 16.5z" />
                                                    <path d="M10 2a.75.75 0 01.75.75v7.69l2.22-2.22a.75.75 0 111.06 1.06l-3.5 3.5a.75.75 0 01-1.06 0l-3.5-3.5a.75.75 0 111.06-1.06l2.22 2.22V2.75A.75.75 0 0110 2z" />
                                                </svg>
                                                Download
                                            </a>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-sm text-slate-500">Belum ada pengumpulan tugas untuk meeting ini.</p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- Manajemen kuis yang terkait dengan meeting. --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <div class="sm:flex sm:justify-between sm:items-center mb-4">
                    <h2 class="text-lg font-semibold text-[var(--color-primary-dark)]">Quiz Meeting</h2>
                    @can('create', \App\Models\Quiz::class)
                        <a href="{{ route('meetings.quizzes.create', $meeting->id) }}"
                            class="mt-2 sm:mt-0 inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.75 4.75a.75.75 0 00-1.5 0v4.5h-4.5a.75.75 0 000 1.5h4.5v4.5a.75.75 0 001.5 0v-4.5h4.5a.75.75 0 000-1.5h-4.5v-4.5z" />
                            </svg>
                            Tambah Quiz
                        </a>
                    @endcan
                </div>
                @if ($meeting->quizzes->count() > 0)
                    <ul class="divide-y divide-slate-200">
                        @foreach ($meeting->quizzes as $quiz)
                            <li class="py-3 flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-medium text-[var(--color-primary-dark)] mb-1">{{ $quiz->title }}</h3>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="inline-flex items-center rounded-md bg-slate-50 px-2 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/10">
                                            Skor Minimum: {{ $quiz->minimum_score }}
                                        </span>
                                        <span class="inline-flex items-center rounded-md bg-slate-50 px-2 py-1 text-xs font-medium text-slate-600 ring-1 ring-inset ring-slate-500/10">
                                            Waktu: {{ $quiz->time_limit }} menit
                                        </span>
                                    </div>
                                    <div class="text-sm text-slate-500">
                                        {{ $quiz->description }}
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    @php
                                        $quizAttempt = $quiz->quizAttempts()->where('user_id', auth()->id())->latest()->first();
                                        $canTakeQuiz = !$quizAttempt || ($quizAttempt && !$quizAttempt->submitted_at);
                                        $onProgress = $quizAttempt && !$quizAttempt->submitted_at;
                                    @endphp
                                    
                                    @if ($canTakeQuiz)
                                        @if (!$onProgress)
                                            <a href="{{ route('meetings.quizzes.attempt.start', [$meeting->id, $quiz]) }}"
                                                class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm2.25 8.5a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5zm0 3a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5z" clip-rule="evenodd" />
                                                </svg>
                                                Mulai Quiz
                                            </a>
                                        @else
                                            <a href="{{ route('meetings.quizzes.attempt.continue', [$meeting->id, $quiz]) }}"
                                                class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 003 3.5v13A1.5 1.5 0 004.5 18h11a1.5 1.5 0 001.5-1.5V7.621a1.5 1.5 0 00-.44-1.06l-4.12-4.122A1.5 1.5 0 0011.378 2H4.5zm2.25 8.5a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5zm0 3a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5z" clip-rule="evenodd" />
                                                </svg>
                                                Lanjutkan Quiz
                                            </a>
                                        @endif
                                    @endif

                                    @can('view', \App\Models\Quiz::class)
                                        <a href="{{ route('meetings.quizzes.show', [$meeting->id, $quiz]) }}"
                                            class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 12.5a2.5 2.5 0 100-5 2.5 2.5 0 000 5z" />
                                                <path fill-rule="evenodd" d="M.664 10.59a1.651 1.651 0 010-1.186A10.004 10.004 0 0110 3c4.257 0 7.893 2.66 9.336 6.41.147.381.146.804 0 1.186A10.004 10.004 0 0110 17c-4.257 0-7.893-2.66-9.336-6.41zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                            </svg>
                                            Lihat
                                        </a>
                                    @endcan
                                    @can('update', $quiz)
                                        <a href="{{ route('meetings.quizzes.edit', [$meeting->id, $quiz]) }}"
                                            class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                                                <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                                            </svg>
                                            Edit
                                        </a>
                                    @endcan

                                    <a href="{{ route('meetings.quizzes.attempts.index', [$meeting->id, $quiz]) }}"
                                        class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 2c-2.236 0-4.43.18-6.57.524C1.993 2.755 1 4.014 1 5.426v5.148c0 1.413.993 2.67 2.43 2.902 1.168.188 2.352.327 3.55.414.28.02.521.18.642.413l1.713 3.293a.75.75 0 001.33 0l1.713-3.293a.783.783 0 01.642-.413 41.102 41.102 0 003.55-.414c1.437-.232 2.43-1.49 2.43-2.902V5.426c0-1.413-.993-2.67-2.43-2.902A41.289 41.289 0 0010 2zM6.75 6a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5zm0 2.5a.75.75 0 000 1.5h3.5a.75.75 0 000-1.5h-3.5z" clip-rule="evenodd" />
                                        </svg>
                                        Lihat Semua Attempt
                                    </a>
                                    @can('delete', $quiz)
                                        <form action="{{ route('meetings.quizzes.destroy', [$meeting->id, $quiz]) }}" method="POST" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus quiz ini?')"
                                                class="inline-flex items-center justify-center rounded-xl bg-red-100 px-3 py-2 text-sm font-semibold text-red-600 shadow-sm hover:bg-red-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-200">
                                                <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-slate-500">Belum ada quiz untuk meeting ini.</p>
                @endif
            </div>
        </div>

        {{-- Riwayat attempt kuis untuk monitoring progres. --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200 mb-8">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-[var(--color-primary-dark)] mb-4">Riwayat Quiz Attempt</h2>
                @if ($meeting->quizzes->count() > 0)
                    @foreach ($meeting->quizzes as $quiz)
                        <div class="mb-6 last:mb-0">
                            <h3 class="text-sm font-medium text-[var(--color-primary-dark)] mb-4">{{ $quiz->title }}</h3>
                            @php
                                $attempts = auth()->user()->role === 'user' 
                                    ? $quiz->quizAttempts()->where('user_id', auth()->id())->latest()->get()
                                    : $quiz->quizAttempts()->latest()->get();
                            @endphp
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
                    @endforeach
                @else
                    <p class="text-sm text-slate-500">Belum ada quiz untuk meeting ini.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
