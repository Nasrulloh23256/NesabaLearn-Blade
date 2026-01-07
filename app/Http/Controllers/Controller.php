<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * Kelas dasar untuk seluruh controller aplikasi agar mewarisi otorisasi dan validasi standar.
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
}
