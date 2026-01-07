@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Profile', 'url' => route('profile')], ['name' => 'Ganti Password']]" />

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-[var(--color-primary-dark)]">Ganti Password</h1>
            <p class="mt-2 text-sm text-slate-600">Ubah password akun Anda untuk meningkatkan keamanan.</p>
        </div>

        <div class="bg-white shadow-sm rounded-2xl p-6">
            <form action="{{ route('profile.password.update') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Current Password --}}
                <div>
                    <label for="current_password" class="block text-sm font-medium text-[var(--color-primary-dark)]">Password Saat Ini <span class="text-rose-500">*</span></label>
                    <input type="password" name="current_password" id="current_password" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('current_password') border-rose-500 @enderror" required>
                    @error('current_password')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- New Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-[var(--color-primary-dark)]">Password Baru <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" id="password" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50 @error('password') border-rose-500 @enderror" required>
                    @error('password')
                        <p class="mt-1 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-[var(--color-primary-dark)]">Konfirmasi Password Baru <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="mt-1 block w-full px-4 py-2.5 rounded-xl border-slate-300 shadow-sm focus:border-[var(--color-accent)] focus:ring focus:ring-[var(--color-accent)] focus:ring-opacity-50" required>
                </div>

                <div class="flex justify-end space-x-2">
                    <a href="{{ route('profile') }}" class="inline-flex justify-center items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl font-medium text-slate-600 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500">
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
