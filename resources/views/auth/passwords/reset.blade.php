{{-- Form reset password setelah menerima tautan. --}}
@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <div class="flex flex-col justify-center w-full h-full">
        <div class="w-full flex justify-center p-4 md:p-6">
            <div class="auth-card">
                <div class="auth-card-header text-center">
                    <h2 class="text-3xl font-extrabold text-gradient-primary">Buat Password Baru</h2>
                    <p>Masukkan password baru untuk menyelesaikan proses reset.</p>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="space-y-5 mt-6">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="auth-field">
                        <label for="email" class="auth-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email"
                            class="auth-input @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-label">Password Baru</label>
                        <div class="auth-password-wrapper">
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                class="auth-input @error('password') border-red-500 @enderror">
                            <button type="button" class="password-toggle" aria-label="Tampilkan password" data-toggle-password="password">
                                <svg class="icon-visible" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.008 9.964 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.008-9.964-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="icon-hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.5a10.522 10.522 0 01-4.293 5.357M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password-confirm" class="auth-label">Konfirmasi Password</label>
                        <div class="auth-password-wrapper">
                            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password"
                                class="auth-input">
                            <button type="button" class="password-toggle" aria-label="Tampilkan konfirmasi password" data-toggle-password="password-confirm">
                                <svg class="icon-visible" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.008 9.964 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.008-9.964-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="icon-hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.5a10.522 10.522 0 01-4.293 5.357M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <button type="submit" class="auth-submit w-full">
                            Reset Password
                        </button>
                    </div>

                    <div class="auth-footer">
                        <span>Ingat password?</span>
                        <a href="{{ route('login') }}" class="gradient-link">Kembali ke Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

