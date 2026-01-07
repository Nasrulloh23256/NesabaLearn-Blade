{{-- Form permintaan tautan reset password. --}}
@extends('layouts.auth')

@section('title', 'Lupa Password')

@section('content')
    <div class="flex flex-col justify-center w-full h-full">
        <div class="w-full flex justify-center p-4 md:p-6">
            <div class="auth-card">
                <div class="auth-card-header text-center">
                    <h2 class="text-3xl font-extrabold text-gradient-primary">Reset Password</h2>
                    <p>Masukkan email terdaftar untuk menerima tautan reset password.</p>
                </div>

                @if (session('status'))
                    <div class="rounded-xl border border-emerald-400 bg-emerald-50 px-4 py-3 text-sm text-emerald-600">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-5 mt-6">
                    @csrf

                    <div class="auth-field">
                        <label for="email" class="auth-label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                            class="auth-input @error('email') border-red-500 @enderror">
                        @error('email')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit" class="auth-submit w-full">
                            Kirim Tautan Reset Password
                        </button>
                    </div>

                    <div class="auth-footer">
                        <span>Sudah ingat password?</span>
                        <a href="{{ route('login') }}" class="gradient-link">Masuk</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
