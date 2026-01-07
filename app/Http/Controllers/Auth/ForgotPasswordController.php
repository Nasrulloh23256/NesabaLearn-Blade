<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;

/**
 * Mengirimkan email tautan reset kata sandi kepada pengguna.
 */
class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Controller Reset Kata Sandi
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani pengiriman email berisi tautan reset kata sandi.
    | Trait bawaan Laravel membantu mempersingkat proses pengiriman notifikasi
    | tersebut kepada pengguna aplikasi.
    |
    */

    use SendsPasswordResetEmails;
}
