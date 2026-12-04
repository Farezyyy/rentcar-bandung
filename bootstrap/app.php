<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias middleware buatan sendiri: dipakai di route sebagai 'role:admin'
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);

        // Halaman HTML dikirim tanpa cache supaya tombol Back browser tidak
        // menampilkan formulir bertoken CSRF lama (penyebab "Page Expired").
        $middleware->web(append: [
            \App\Http\Middleware\NoStoreResponse::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        /*
         * Token CSRF tidak cocok hampir selalu berarti halaman formulir yang
         * dikirim sudah basi: tombol Masuk diklik dua kali, tombol Back browser,
         * tab lama dibuka sebelum login/logout, atau sesi kedaluwarsa.
         * Jangan tampilkan halaman 419 buntu; antar pengguna ke tempat yang benar.
         *
         * Catatan: Laravel sudah mengubah TokenMismatchException menjadi
         * HttpException(419) sebelum callback ini dipanggil, jadi yang dicek
         * adalah status 419-nya, bukan kelas exception-nya.
         */
        $exceptions->render(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Sesi sudah kedaluwarsa. Muat ulang halaman lalu kirim lagi.',
                ], 419);
            }

            // Logout dengan token basi: tetap keluarkan, jangan terjebak di 419.
            if ($request->is('logout')) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('status', 'Kamu sudah keluar.');
            }

            // Formulir login/register: klik ganda atau halaman basi.
            if ($request->is('login') || $request->is('register')) {
                if (Auth::check()) {
                    return redirect()->route('dashboard')
                        ->with('status', 'Kamu sudah masuk, jadi langsung diantar ke dashboard.');
                }

                return redirect()->route($request->is('login') ? 'login' : 'register')
                    ->with('error', 'Halaman formulir sudah kedaluwarsa. Silakan isi email dan password sekali lagi.');
            }

            // Formulir lain: kembali ke halaman asal dengan token baru.
            if (Auth::check()) {
                return redirect()->back()
                    ->with('error', 'Sesi formulir sudah kedaluwarsa, jadi kiriman tadi tidak diproses. Muat ulang halaman, lalu kirim lagi.');
            }

            return redirect()->route('login')
                ->with('error', 'Sesi kamu sudah kedaluwarsa. Silakan masuk lagi.');
        });
    })->create();
