@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Users', 'url' => route('users.index')], ['name' => 'Detail Pengguna']]" />

        {{-- page header --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">Detail Pengguna</h1>
                <p class="text-sm text-slate-500">Informasi lengkap tentang pengguna.</p>
            </div>

            {{-- right: actions --}}
            <div class="grid grid-flow-col sm:auto-cols-max justify-start sm:justify-end gap-2">
                @can('update', $user)
                    <a href="{{ route('users.edit', $user->id) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                        <svg class="-ml-0.5 mr-1.5 h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path d="M5.433 13.917l1.262-3.155A4 4 0 017.58 9.42l6.92-6.918a2.121 2.121 0 013 3l-6.92 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 01-.65-.65z" />
                            <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0010 3H4.75A2.75 2.75 0 002 5.75v9.5A2.75 2.75 0 004.75 18h9.5A2.75 2.75 0 0017 15.25V10a.75.75 0 00-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5z" />
                        </svg>
                        Edit Pengguna
                    </a>
                @endcan
            </div>
        </div>

        {{-- user details --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200">
            <div class="p-6">
                <div class="space-y-6">
                    {{-- basic info --}}
                    <div>
                        <h2 class="text-lg font-medium text-[var(--color-primary-dark)] mb-4">Informasi Dasar</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                                <div class="text-sm text-slate-900">{{ $user->name }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                                <div class="text-sm text-slate-900">{{ $user->email }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Role</label>
                                <div class="text-sm text-slate-900">
                                    @if ($user->role === 'admin')
                                        <span class="inline-flex items-center rounded-md bg-purple-50 px-2 py-1 text-xs font-medium text-purple-700 ring-1 ring-inset ring-purple-700/10">Admin</span>
                                    @elseif ($user->role === 'teacher')
                                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10">Pengajar</span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-700/10">Siswa</span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Bergabung</label>
                                <div class="text-sm text-slate-900">{{ $user->created_at->format('d F Y') }}</div>
                            </div>
                        </div>
                    </div>

                    {{-- additional info --}}
                    <div>
                        <h2 class="text-lg font-medium text-[var(--color-primary-dark)] mb-4">Informasi Tambahan</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Terakhir Login</label>
                                <div class="text-sm text-slate-900">{{ $user->last_login_at ? $user->last_login_at->format('d F Y H:i') : 'Belum Pernah Login' }}</div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Status</label>
                                <div class="text-sm text-slate-900">
                                    @if ($user->is_active)
                                        <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-700/10">Aktif</span>
                                    @else
                                        <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-700/10">Tidak Aktif</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection