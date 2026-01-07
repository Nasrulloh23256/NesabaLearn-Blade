{{-- Form pendaftaran akun baru. --}}
@extends('layouts.auth')

@section('title', 'Register')

@section('content')
    <div class="flex flex-col justify-center w-full h-full">
        <div class="w-full flex justify-center p-4 md:p-6">
            <div class="auth-card">
                <div class="auth-card-header" style="text-align: center;">
                    <h2 class="text-3xl font-extrabold text-gradient-primary">Create your account</h2>
                    <p>Lengkapi data berikut untuk membuat akun baru</p>
                </div>
                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <div class="auth-field">
                        <label for="name" class="auth-label">Nama Lengkap</label>
                        <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}"
                            class="auth-input @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="email" class="auth-label">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                            class="auth-input @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password" class="auth-label">Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" required
                            class="auth-input @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <label for="password-confirm" class="auth-label">Konfirmasi Password</label>
                        <input id="password-confirm" name="password_confirmation" type="password" autocomplete="new-password" required
                            class="auth-input">
                    </div>

                    <div>
                        <button type="submit" class="auth-submit">
                            Daftar
                        </button>
                    </div>

                    <div class="auth-footer">
                        <span>Sudah punya akun?</span>
                        <a href="{{ route('login') }}" class="gradient-link">Masuk sekarang</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
