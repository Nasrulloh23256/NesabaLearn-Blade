<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Memaksa penggunaan skema HTTPS saat aplikasi diakses melalui domain Ngrok.
 */
class HandleNgrokHttps
{
    /**
     * Menangani request masuk dan menyesuaikan skema URL jika diperlukan.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Jika domain menggunakan Ngrok, paksa seluruh URL menjadi HTTPS untuk menghindari mixed content.
        if (str_ends_with($request->getHost(), '.ngrok-free.app')) {
            URL::forceScheme('https');
        }

        return $next($request);
    }
}
