{{-- Detail tampilan materi meeting (konten atau video). --}}
@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Meetings', 'url' => route('meetings.index')], ['name' => $meeting->title, 'url' => route('meetings.show', $meeting->id)], ['name' => 'Detail Materi']]" />

        {{-- Header halaman detail materi. --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">Detail Materi</h1>
                <p class="text-sm text-slate-500">Halaman ini menampilkan detail materi meeting.</p>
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
                @can('update', $material)
                    <a href="{{ route('meetings.materials.edit', [$meeting->id, $material->id]) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                            <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                        </svg>
                        Edit Materi
                    </a>
                @endcan
            </div>
        </div>

        {{-- Konten materi sesuai tipe yang dipilih. --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200">
            <div class="p-6">
                <h2 class="text-lg font-semibold text-[var(--color-primary-dark)] mb-4">{{ $material->name }}</h2>
                @if ($material->type === 'content')
                    <div class="prose prose-sm max-w-none text-slate-500">
                        {!! $material->content !!}
                    </div>
                @else
                    <div class="mt-4">
                        @if ($streamUrl)
                            <video class="w-full rounded-lg" controls preload="metadata">
                                <source src="{{ $streamUrl }}" type="{{ $mimeType ?? 'video/mp4' }}">
                                Browser Anda tidak mendukung pemutaran video.
                            </video>
                        @else
                            <div class="rounded-lg border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
                                Video materi tidak tersedia atau belum diunggah.
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
