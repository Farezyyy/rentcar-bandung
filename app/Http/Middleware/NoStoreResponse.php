<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kirim halaman HTML dengan Cache-Control: no-store.
 *
 * Tanpa ini browser boleh menyimpan halaman di back/forward cache. Setelah
 * login/logout Laravel mengganti sesi & token CSRF, jadi formulir yang
 * dipulihkan dari cache membawa token lama dan kiriman berikutnya berakhir
 * di halaman 419 "Page Expired".
 */
class NoStoreResponse
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Redirect sudah aman (browser selalu meminta ulang), cukup HTML-nya saja.
        if ($response->isRedirection() || $response->isInformational()) {
            return $response;
        }

        if (! str_contains((string) $response->headers->get('Content-Type'), 'text/html')) {
            return $response;
        }

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');

        return $response;
    }
}
