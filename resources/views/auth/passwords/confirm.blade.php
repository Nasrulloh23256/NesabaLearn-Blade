{{-- Form konfirmasi password sebelum aksi sensitif. --}}
@extends('layouts.auth')

@section('title', 'Konfirmasi Password')

@section('content')
    <div class="flex flex-col justify-center w-full h-full">
        <div class="w-full flex justify-center p-4 md:p-6">
            <div class="auth-card">
                <div class="auth-card-header text-center">
                    <h2 class="text-3xl font-extrabold text-gradient-primary">Konfirmasi Password</h2>
                    <p>Masukkan password Anda untuk melanjutkan proses.</p>
                </div>

                <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5 mt-6">
                    @csrf

                    <div class="auth-field">
                        <label for="password" class="auth-label">Password</label>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            class="auth-input @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <button type="submit" class="auth-submit w-full">
                            Konfirmasi
                        </button>
                    </div>

                    @if (Route::has('password.request'))
                        <div class="auth-footer">
                            <span>Lupa password?</span>
                            <a href="{{ route('password.request') }}" class="gradient-link">Reset di sini</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection

