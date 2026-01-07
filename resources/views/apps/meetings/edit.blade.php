{{-- Formulir edit meeting termasuk pengelolaan lampiran. --}}
@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => 'Edit Meeting']]" />

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[var(--color-primary-dark)]">Edit Meeting</h1>
            <p class="mt-2 text-sm text-slate-600">Ubah informasi meeting yang sudah ada seperti judul, URL, waktu, deskripsi, dan lampiran.</p>
        </div>

        <div class="bg-white shadow-sm rounded-2xl p-6">

            {{-- Form tersembunyi untuk menghapus lampiran yang sudah ada. --}}
            @if ($meeting->attachments->count() > 0)
                @foreach ($meeting->attachments as $attachment)
                    <form id="delete-attachment-{{ $attachment->id }}" action="{{ route('meetings.attachments.destroy', [$meeting->id, $attachment->id]) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endforeach
            @endif

            <form action="{{ route('meetings.update', $meeting->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Informasi dasar meeting (judul, tipe, jadwal). --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Title --}}
                    <div>
                        <label for="title" class="block text-sm font-medium text-[var(--color-primary-dark)]">Judul Meeting <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" id="title" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('title') border-rose-500 @enderror" value="{{ old('title', $meeting->title) }}" required>
                        @error('title')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div>
                        <label for="type" class="block text-sm font-medium text-[var(--color-primary-dark)]">Tipe Meeting <span class="text-rose-500">*</span></label>
                        <select name="type" id="type" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('type') border-rose-500 @enderror" required>
                            <option value="">Pilih Tipe Meeting</option>
                            <option value="editorial" {{ old('type', $meeting->type) === 'editorial' ? 'selected' : '' }}>Editorial</option>
                            <option value="article" {{ old('type', $meeting->type) === 'article' ? 'selected' : '' }}>Article</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting URL --}}
                    <div>
                        <label for="meeting_url" class="block text-sm font-medium text-[var(--color-primary-dark)]">URL Meeting</label>
                        <input type="url" name="meeting_url" id="meeting_url" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('meeting_url') border-rose-500 @enderror" value="{{ old('meeting_url', $meeting->meeting_url) }}" placeholder="https://meet.google.com/xxx-xxxx-xxx">
                        @error('meeting_url')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting Date --}}
                    <div>
                        <label for="meeting_date" class="block text-sm font-medium text-[var(--color-primary-dark)]">Tanggal Meeting <span class="text-rose-500">*</span></label>
                        <input type="date" name="meeting_date" id="meeting_date" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('meeting_date') border-rose-500 @enderror" value="{{ old('meeting_date', \Carbon\Carbon::parse($meeting->meeting_date)->format('Y-m-d')) }}" required>
                        @error('meeting_date')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting Time --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="start_time" class="block text-sm font-medium text-[var(--color-primary-dark)]">Waktu Mulai <span class="text-rose-500">*</span></label>
                            <input type="time" name="start_time" id="start_time" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('start_time') border-rose-500 @enderror" value="{{ old('start_time', \Carbon\Carbon::parse($meeting->start_time)->format('H:i')) }}" required>
                            @error('start_time')
                                <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_time" class="block text-sm font-medium text-[var(--color-primary-dark)]">Waktu Selesai <span class="text-rose-500">*</span></label>
                            <input type="time" name="end_time" id="end_time" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('end_time') border-rose-500 @enderror" value="{{ old('end_time', \Carbon\Carbon::parse($meeting->end_time)->format('H:i')) }}" required>
                            @error('end_time')
                                <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-[var(--color-primary-dark)]">Deskripsi Meeting</label>
                    <textarea name="description" id="description" rows="4" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('description') border-rose-500 @enderror">{{ old('description', $meeting->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lampiran saat ini yang bisa dihapus. --}}
                @if ($meeting->attachments->count() > 0)
                    <div>
                        <label class="block text-sm font-medium text-[var(--color-primary-dark)] mb-2">Lampiran Saat Ini</label>
                        <div class="space-y-2">
                            @foreach ($meeting->attachments as $attachment)
                                <div class="flex items-center justify-between py-2 px-4 bg-slate-50 rounded-xl">
                                    <div class="flex items-center space-x-2">
                                        <svg class="h-5 w-5 text-slate-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M15.621 4.379a3 3 0 00-4.242 0l-7 7a3 3 0 004.241 4.243h.001l.497-.5a.75.75 0 011.064 1.057l-.498.501-.002.002a4.5 4.5 0 01-6.364-6.364l7-7a4.5 4.5 0 016.368 6.36l-3.455 3.553A2.625 2.625 0 119.52 9.52l3.45-3.451a.75.75 0 111.061 1.06l-3.45 3.451a1.125 1.125 0 001.587 1.595l3.454-3.553a3 3 0 000-4.242z" clip-rule="evenodd" />
                                        </svg>
                                        <a href="{{ route('meetings.attachments.download', [$meeting->id, $attachment->id]) }}" class="text-sm font-medium text-[var(--color-primary-dark)] hover:text-[var(--color-accent)]">{{ $attachment->title }}</a>
                                    </div>
                                    <button type="button" onclick="document.getElementById('delete-attachment-{{ $attachment->id }}').submit()" class="text-rose-600 hover:text-rose-700">
                                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 006 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 10.23 1.482l.149-.022.841 10.518A2.75 2.75 0 007.596 19h4.807a2.75 2.75 0 002.742-2.53l.841-10.52.149.023a.75.75 0 00.23-1.482A41.03 41.03 0 0014 4.193V3.75A2.75 2.75 0 0011.25 1h-2.5zM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4zM8.58 7.72a.75.75 0 00-1.5.06l.3 7.5a.75.75 0 101.5-.06l-.3-7.5zm4.34.06a.75.75 0 10-1.5-.06l-.3 7.5a.75.75 0 101.5.06l.3-7.5z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Tambah lampiran baru untuk meeting. --}}
                <div>
                    <label for="attachments" class="block text-sm font-medium text-[var(--color-primary-dark)]">Tambah Lampiran Baru</label>
                    <div class="mt-1">
                        <input type="file" name="attachments[]" id="attachments" class="block w-full px-4 py-2.5 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-[var(--color-accent)]/10 file:text-[var(--color-accent)] hover:file:bg-[var(--color-accent)]/20 @error('attachments.*') border-rose-500 @enderror" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png">
                        <p class="mt-1 text-sm text-slate-500">Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, JPEG, PNG. Maksimal 10MB per file.</p>
                    </div>
                    @error('attachments.*')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Materi tambahan untuk dibagikan ke peserta. --}}
                <div>
                    <label for="materials" class="block text-sm font-medium text-[var(--color-primary-dark)]">Materi Meeting</label>
                    <div class="mt-1">
                        <input type="file" name="materials[]" id="materials" class="block w-full px-4 py-2.5 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-[var(--color-accent)]/10 file:text-[var(--color-accent)] hover:file:bg-[var(--color-accent)]/20 @error('materials.*') border-rose-500 @enderror" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx">
                        <p class="mt-1 text-sm text-slate-500">Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX. Maksimal 10MB per file.</p>
                    </div>
                    @error('materials.*')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                @enderror
                </div>

                <div class="flex justify-end space-x-2">
                    <a href="{{ route('meetings.index') }}" class="inline-flex justify-center items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl font-medium text-slate-600 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">
                        <svg class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.793 2.232a.75.75 0 01-.025 1.06L3.622 7.25h10.003a5.375 5.375 0 010 10.75H10.75a.75.75 0 010-1.5h2.875a3.875 3.875 0 000-7.75H3.622l4.146 3.957a.75.75 0 01-1.036 1.085l-5.5-5.25a.75.75 0 010-1.085l5.5-5.25a.75.75 0 011.06.025z" clip-rule="evenodd" />
                        </svg>
                        Kembali
                    </a>
                    <button type="submit" class="inline-flex justify-center items-center px-4 py-2 bg-[var(--color-accent)] hover:bg-[var(--color-accent)]/90 rounded-xl font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-accent)]">
                        <svg class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                            <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
