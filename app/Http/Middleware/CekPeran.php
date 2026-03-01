<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekPeran
{
    public function handle(Request $request, Closure $next, string $peran): Response
    {
        // Jika belum login, lempar ke halaman masuk
        if (!Auth::check()) {
            return redirect('/masuk');
        }

        // Jika perannya tidak sesuai dengan yang diizinkan rute, tolak akses (Error 403)
        if (Auth::user()->role !== $peran) {
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin membuka halaman ini.');
        }

        return $next($request);
    }
}