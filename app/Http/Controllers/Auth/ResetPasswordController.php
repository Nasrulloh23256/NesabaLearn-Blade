<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;

/**
 * Menangani permintaan reset kata sandi dan proses penggantiannya.
 */
class ResetPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Controller Reset Kata Sandi
    |--------------------------------------------------------------------------
    |
    | Controller ini menangani permintaan reset kata sandi dan memanfaatkan
    | trait bawaan Laravel untuk memudahkan penyesuaian perilaku proses reset.
    |
    */

    use ResetsPasswords;

    /**
     * Rute tujuan setelah reset kata sandi berhasil.
     *
     * @var string
     */
    protected $redirectTo = '/';
}
