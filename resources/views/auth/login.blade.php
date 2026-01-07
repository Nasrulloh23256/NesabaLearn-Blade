{{-- Form login utama NesabaLearn. --}}
@extends('layouts.auth')

@section('title', 'Login')

@section('content')
    <div class="flex flex-col justify-center w-full h-full">
        <div class="w-full flex justify-center p-4 md:p-6">
            <div class="auth-card">
                <div class="auth-card-header" style="text-align: center;">
                    <h2 class="text-3xl font-extrabold text-gradient-primary">Log in to your account</h2>
                    <p>Enter your email and password below to log in</p>
                </div>
                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div class="auth-field">
                        <label for="email" class="auth-label">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                            class="auth-input @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="auth-field">
                        <div class="flex items-center justify-between">
                            <label for="password" class="auth-label">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="gradient-link text-sm">Forgot password?</a>
                            @endif
                        </div>
                        <div class="auth-password-wrapper">
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                class="auth-input auth-input-password @error('password') border-red-500 @enderror">
                            <button type="button" class="password-toggle" aria-label="Show password" data-toggle-password="password">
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

                    <div class="auth-remember">
                        <input id="remember" name="remember" type="checkbox" class="auth-checkbox">
                        <label for="remember">Remember me</label>
                    </div>

                    <div>
                        <button type="submit" class="auth-submit">
                            Login
                        </button>
                    </div>

                    <div class="auth-footer">
                        <span>Belum punya akun?</span>
                        <a href="{{ route('register') }}" class="gradient-link">Daftar Sekarang</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
