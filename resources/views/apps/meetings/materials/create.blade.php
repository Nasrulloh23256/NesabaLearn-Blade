{{-- Formulir untuk menambahkan materi ke meeting. --}}
@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto" x-data="{ materialType: '{{ old('type', 'content') }}' }">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => 'Detail Pertemuan', 'url' => route('meetings.show', $meeting->id)], ['name' => 'Tambah Materi']]" />

        {{-- Header halaman tambah materi. --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">Tambah Materi Meeting</h1>
                <p class="text-sm text-slate-500">Halaman ini digunakan untuk menambahkan materi meeting baru.</p>
            </div>
        </div>

        {{-- Form input materi dengan opsi konten atau video. --}}
        <form action="{{ route('meetings.materials.store', $meeting->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="bg-white shadow-sm rounded-2xl border border-slate-200 p-6">
                <div class="space-y-6">
                    {{-- Meeting Material Type --}}
                    <div>
                        <label for="type" class="block text-sm font-medium text-[var(--color-primary-dark)]">Tipe Materi</label>
                        <div class="mt-1">
                            <select name="type" id="type" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('type') border-rose-500 @enderror" x-model="materialType">
                                <option value="content" {{ old('type') == 'content' ? 'selected' : '' }}>Konten</option>
                                <option value="video" {{ old('type') == 'video' ? 'selected' : '' }}>Video</option>
                            </select>
                        </div>
                        @error('type')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting Material Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-[var(--color-primary-dark)]">Nama Materi</label>
                        <div class="mt-1">
                            <input type="text" name="name" id="name" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('name') border-rose-500 @enderror" value="{{ old('name') }}" placeholder="Masukkan nama materi">
                        </div>
                        @error('name')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting Material Content --}}
                    <div x-show="materialType === 'content'">
                        <label for="content" class="block text-sm font-medium text-[var(--color-primary-dark)]">Konten Materi</label>
                        <div class="mt-1">
                            <textarea name="content" id="content" class="block w-full rounded-xl border-slate-200 text-sm focus:border-[var(--color-accent)] focus:ring-[var(--color-accent)] @error('content') border-rose-500 @enderror" rows="10" placeholder="Masukkan konten materi">{{ old('content') }}</textarea>
                        </div>
                        @error('content')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting Material Video File --}}
                    <div x-show="materialType === 'video'">
                        <label for="content" class="block text-sm font-medium text-[var(--color-primary-dark)]">File Video</label>
                        <div class="mt-1">
                            <input type="file" name="content" id="content" accept="video/*" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('content') border-rose-500 @enderror">
                            <p class="mt-1 text-sm text-slate-500">Format yang didukung: MP4, WebM, Ogg</p>
                        </div>
                        @error('content')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('meetings.show', $meeting->id) }}" class="inline-flex justify-center items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl font-medium text-slate-600 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">
                            <svg class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M7.793 2.232a.75.75 0 01-.025 1.06L3.622 7.25h10.003a5.375 5.375 0 010 10.75H10.75a.75.75 0 010-1.5h2.875a3.875 3.875 0 000-7.75H3.622l4.146 3.957a.75.75 0 01-1.036 1.085l-5.5-5.25a.75.75 0 010-1.085l5.5-5.25a.75.75 0 011.06.025z" clip-rule="evenodd" />
                            </svg>
                            Kembali
                        </a>
                        <button type="submit" class="inline-flex justify-center items-center px-4 py-2 bg-[var(--color-accent)] hover:bg-[var(--color-accent)]/90 rounded-xl font-medium text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[var(--color-accent)]">
                            <svg class="-ml-1 mr-2 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M3.75 3A1.75 1.75 0 002 4.75v10.5c0 .966.784 1.75 1.75 1.75h12.5A1.75 1.75 0 0018 15.25v-8.5a1.75 1.75 0 00-1.75-1.75h-4.057a.75.75 0 01-.53-.22L9.5 2.62a.75.75 0 00-.53-.22H3.75zM6 9.5a.75.75 0 01.75-.75h6.5a.75.75 0 010 1.5h-6.5A.75.75 0 016 9.5zm.75 2.75a.75.75 0 000 1.5h6.5a.75.75 0 000-1.5h-6.5z" clip-rule="evenodd" />
                            </svg>
                            Simpan
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi ClassicEditor untuk field konten materi.
            ClassicEditor
                .create(document.querySelector('#content'), {
                    toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|', 'outdent', 'indent', '|', 'blockQuote', 'insertTable', 'undo', 'redo']
                })
                .catch(error => {
                    console.error(error);
                });
        });
    </script>
@endpush
