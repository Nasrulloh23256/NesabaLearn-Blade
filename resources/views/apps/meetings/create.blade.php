{{-- Formulir pembuatan meeting baru. --}}
@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => 'Tambah Meeting']]" />

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[var(--color-primary-dark)]">Tambah Meeting</h1>
            <p class="mt-2 text-sm text-slate-600">Buat jadwal meeting baru dengan mengisi informasi seperti judul, URL, waktu, deskripsi, dan lampiran.</p>
        </div>

        <div class="bg-white shadow-sm rounded-2xl p-6">

            <form action="{{ route('meetings.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Informasi dasar meeting (judul, tipe, jadwal). --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Title --}}
                    <div>
                        <label for="title" class="block text-sm font-medium text-[var(--color-primary-dark)]">Judul Meeting <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" id="title" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('title') border-rose-500 @enderror" value="{{ old('title') }}" required>
                        @error('title')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div>
                        <label for="type" class="block text-sm font-medium text-[var(--color-primary-dark)]">Tipe Meeting <span class="text-rose-500">*</span></label>
                        <select name="type" id="type" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('type') border-rose-500 @enderror" required>
                            <option value="">Pilih Tipe Meeting</option>
                            <option value="editorial" {{ old('type') === 'editorial' ? 'selected' : '' }}>Editorial</option>
                            <option value="article" {{ old('type') === 'article' ? 'selected' : '' }}>Article</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting URL --}}
                    <div>
                        <label for="meeting_url" class="block text-sm font-medium text-[var(--color-primary-dark)]">URL Meeting</label>
                        <input type="url" name="meeting_url" id="meeting_url" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('meeting_url') border-rose-500 @enderror" value="{{ old('meeting_url') }}" placeholder="https://meet.google.com/xxx-xxxx-xxx">
                        @error('meeting_url')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting Date --}}
                    <div>
                        <label for="meeting_date" class="block text-sm font-medium text-[var(--color-primary-dark)]">Tanggal Meeting <span class="text-rose-500">*</span></label>
                        <input type="date" name="meeting_date" id="meeting_date" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('meeting_date') border-rose-500 @enderror" value="{{ old('meeting_date') }}" required>
                        @error('meeting_date')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting Time --}}
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="start_time" class="block text-sm font-medium text-[var(--color-primary-dark)]">Waktu Mulai <span class="text-rose-500">*</span></label>
                            <input type="time" name="start_time" id="start_time" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('start_time') border-rose-500 @enderror" value="{{ old('start_time') }}" required>
                            @error('start_time')
                                <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_time" class="block text-sm font-medium text-[var(--color-primary-dark)]">Waktu Selesai <span class="text-rose-500">*</span></label>
                            <input type="time" name="end_time" id="end_time" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('end_time') border-rose-500 @enderror" value="{{ old('end_time') }}" required>
                            @error('end_time')
                                <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-[var(--color-primary-dark)]">Deskripsi Meeting</label>
                    <textarea name="description" id="description" rows="4" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('description') border-rose-500 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Lampiran pendukung seperti materi atau referensi. --}}
                <div>
                    <label for="attachments" class="block text-sm font-medium text-[var(--color-primary-dark)]">Lampiran</label>
                    <div class="mt-1">
                        <input type="file" name="attachments[]" id="attachments" class="blockmt-1 block w-full px-4 py-2.5 text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-[var(--color-accent)]/10 file:text-[var(--color-accent)] hover:file:bg-[var(--color-accent)]/20 @error('attachments.*') border-rose-500 @enderror" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png">
                        <p class="mt-1 text-sm text-slate-500">Format yang didukung: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, JPG, JPEG, PNG. Maksimal 10MB per file.</p>
                    </div>
                    @error('attachments.*')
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
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm.75-11.25a.75.75 0 00-1.5 0v2.5h-2.5a.75.75 0 000 1.5h2.5v2.5a.75.75 0 001.5 0v-2.5h2.5a.75.75 0 000-1.5h-2.5v-2.5z" clip-rule="evenodd" />
                        </svg>
                        Tambah Meeting
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
