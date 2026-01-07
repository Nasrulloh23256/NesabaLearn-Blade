@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Users', 'url' => route('users.index')], ['name' => 'Edit Pengguna']]" />

        {{-- page header --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">Edit Pengguna</h1>
                <p class="text-sm text-slate-500">Perbarui informasi pengguna.</p>
            </div>
        </div>

        {{-- form --}}
        <div class="bg-white shadow-sm rounded-2xl border border-slate-200">
            <div class="p-6">
                <form action="{{ route('users.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        {{-- basic info --}}
                        <div>
                            <h2 class="text-lg font-medium text-[var(--color-primary-dark)] mb-4">Informasi Dasar</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama</label>
                                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                                        class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50">
                                    @error('name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                        class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50">
                                    @error('email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="role" class="block text-sm font-medium text-slate-700 mb-1">Role</label>
                                    <select name="role" id="role"
                                        class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50">
                                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                                        <option value="teacher" {{ old('role', $user->role) === 'teacher' ? 'selected' : '' }}>Pengajar</option>
                                        <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Siswa</option>
                                    </select>
                                    @error('role')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- actions --}}
                        <div class="flex items-center justify-end space-x-3">
                            <a href="{{ route('users.show', $user->id) }}"
                                class="inline-flex items-center justify-center rounded-xl bg-white px-3 py-2 text-sm font-semibold text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-200">
                                Batal
                            </a>
                            <button type="submit"
                                class="inline-flex items-center justify-center rounded-xl bg-[var(--color-accent)] px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[var(--color-accent)]/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[var(--color-accent)]">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection