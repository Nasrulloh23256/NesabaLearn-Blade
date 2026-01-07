<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * Mengelola proses pendaftaran pengguna baru sekaligus validasinya.
 */
class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Controller Pendaftaran
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani pendaftaran pengguna baru sekaligus proses
    | validasi dan pembuatannya. Trait bawaan Laravel membantu menyediakan
    | fungsi-fungsi utama tanpa tambahan kode yang rumit.
    |
    */

    use RegistersUsers;

    /**
     * Rute tujuan setelah pendaftaran berhasil.
     *
     * @var string
     */
    protected $redirectTo = '/dashboard';

    /**
     * Mendaftarkan middleware agar hanya tamu yang bisa mengakses form daftar.
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Menyediakan rules validasi untuk permintaan pendaftaran.
     *
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Membuat entitas user baru setelah data tervalidasi.
     *
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
        ]);
    }

    /**
     * Menentukan rute pengalihan setelah pendaftaran selesai.
     */
    protected function redirectTo()
    {
        $user = auth()->user();

        if ($user && $user->role === 'admin') {
            return route('dashboard.index');
        }

        return route('dashboard.index');
    }
}
