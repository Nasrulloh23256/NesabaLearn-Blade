<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Mengelola proses autentikasi login dan pengalihan pasca login.
 */
class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Controller Login
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani autentikasi pengguna ke dalam aplikasi serta
    | mengatur pengalihan setelah login. Trait bawaan Laravel menyediakan
    | sebagian besar fungsionalitas secara otomatis.
    |
    */

    use AuthenticatesUsers;

    /**
     * Lokasi default pengalihan setelah pengguna berhasil login.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Mendaftarkan middleware yang diperlukan untuk aksi login/logout.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Menentukan rute pengalihan setelah login berdasarkan peran pengguna.
     */
    protected function redirectTo()
    {
        $user = auth()->user();

        if ($user && $user->role === 'admin') {
            return route('dashboard.index');
        }

        return route('dashboard.index');
    }

    /**
     * Menentukan respons ketika kredensial login tidak valid.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        throw ValidationException::withMessages([
            'password' => ['Password yang Anda masukkan tidak sesuai.'],
        ]);
    }
}
