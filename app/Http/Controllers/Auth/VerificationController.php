<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;

/**
 * Mengelola proses verifikasi email setelah pengguna mendaftar.
 */
class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Controller Verifikasi Email
    |--------------------------------------------------------------------------
    |
    | Controller ini bertugas menangani verifikasi email bagi pengguna baru.
    | Pengguna juga dapat meminta pengiriman ulang jika belum menerima email
    | verifikasi sebelumnya.
    |
    */

    use VerifiesEmails;

    /**
     * Rute pengalihan setelah verifikasi berhasil.
     *
     * @var string
     */
    protected $redirectTo = '/';

    /**
     * Mendaftarkan middleware yang relevan untuk proses verifikasi email.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('signed')->only('verify');
        $this->middleware('throttle:6,1')->only('verify', 'resend');
    }
}
