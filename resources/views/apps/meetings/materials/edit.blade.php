{{-- Formulir untuk mengubah materi meeting yang sudah ada. --}}
@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto" x-data="{ materialType: '{{ old('type', $material->type) }}' }">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => $meeting->title, 'url' => route('meetings.show', $meeting->id)], ['name' => 'Edit Materi']]" />

        {{-- Header halaman edit materi. --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">Edit Materi</h1>
                <p class="text-sm text-slate-500">Halaman ini digunakan untuk mengubah materi meeting.</p>
            </div>

            {{-- right: actions --}}
            <div class="grid grid-flow-col sm:auto-cols-max justify-start sm:justify-end gap-2">
                <a href="{{ route('meetings.show', $meeting->id) }}"
                    class="inline-flex items-center justify-center rounded-xl bg-slate-100 px-3 py-2 text-sm font-semibold text-slate-600 shadow-sm hover:bg-slate-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                    <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M17 10a.75.75 0 01-.75.75H5.612l4.158 3.96a.75.75 0 11-1.04 1.08l-5.5-5.25a.75.75 0 010-1.08l5.5-5.25a.75.75 0 111.04 1.08L5.612 9.25H16.25A.75.75 0 0117 10z" clip-rule="evenodd" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        {{-- Form pengeditan materi dengan pilihan konten atau video. --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200">
            <form action="{{ route('meetings.materials.update', [$meeting->id, $material->id]) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    {{-- Meeting Material Type --}}
                    <div>
                        <label for="type" class="block text-sm font-medium text-[var(--color-primary-dark)]">Tipe Materi</label>
                        <div class="mt-1">
                            <select name="type" id="type" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('type') border-rose-500 @enderror" x-model="materialType">
                                <option value="content" {{ old('type', $material->type) == 'content' ? 'selected' : '' }}>Konten</option>
                                <option value="video" {{ old('type', $material->type) == 'video' ? 'selected' : '' }}>Video</option>
                            </select>
                        </div>
                        @error('type')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Meeting Material Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-[var(--color-primary-dark)]">Nama Materi</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" value="{{ old('name', $material->name) }}"
                                class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('name') ring-red-600 focus:ring-red-600 @enderror"
                                placeholder="Masukkan nama materi">
                            @error('name')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Meeting Material Content --}}
                    <div x-show="materialType === 'content'">
                        <label for="content" class="block text-sm font-medium text-[var(--color-primary-dark)]">Konten Materi</label>
                        <div class="mt-2">
                            <textarea name="content" id="content" rows="10"
                                class="block w-full rounded-lg border-0 py-2 text-[var(--color-primary-dark)] shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-[var(--color-accent)] sm:text-sm sm:leading-6 @error('content') ring-red-600 focus:ring-red-600 @enderror"
                                placeholder="Masukkan konten materi">{{ old('content', $material->content) }}</textarea>
                            @error('content')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Meeting Material Video File --}}
                    <div x-show="materialType === 'video'">
                        <label for="content" class="block text-sm font-medium text-[var(--color-primary-dark)]">File Video</label>
                        <div class="mt-1">
                            @if ($material->type === 'video')
                                <div class="mb-2">
                                    <video class="w-full rounded-lg" controls>
                                        <source src="{{ Storage::url($material->content) }}" type="video/mp4">
                                        Browser Anda tidak mendukung pemutaran video.
                                    </video>
                                </div>
                            @endif
                            <input type="file" name="content" id="content" accept="video/*" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('content') border-rose-500 @enderror">
                            <p class="mt-1 text-sm text-slate-500">Format yang didukung: MP4, WebM, Ogg</p>
                        </div>
                        @error('content')
                            <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- submit --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                            <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Inisialisasi editor teks untuk konten materi.
                ClassicEditor
                    .create(document.querySelector('#content'))
                    .catch(error => {
                        console.error(error);
                    });
            });
        </script>
    @endpush
@endsection
