<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ConfirmsPasswords;

/**
 * Memastikan pengguna mengonfirmasi ulang kata sandi sebelum akses sensitif.
 */
class ConfirmPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Controller Konfirmasi Kata Sandi
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani permintaan konfirmasi ulang kata sandi dengan
    | bantuan trait bawaan Laravel. Anda tetap dapat menyesuaikan metodenya
    | sesuai kebutuhan aplikasi.
    |
    */

    use ConfirmsPasswords;

    /**
     * Rute fallback ketika URL tujuan tidak tersedia.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Daftarkan middleware agar hanya pengguna terautentikasi yang bisa mengakses.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
}
