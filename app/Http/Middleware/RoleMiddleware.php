<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Dipakai di route: ->middleware('role:admin') atau ->middleware('role:admin,user').
     *
     * Parameter setelah titik dua ditangkap sebagai daftar role yang boleh lewat.
     * Kalau role user tidak ada di daftar itu, permintaan ditolak dengan 403.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        // Jaring pengaman: route dengan middleware role biasanya sudah memakai 'auth'.
        if (! $user) {
            return redirect()->route('login');
        }

        if (! in_array($user->role, $roles, true)) {
            abort(403, 'Kamu tidak punya hak akses ke halaman ini.');
        }

        return $next($request);
    }
}
