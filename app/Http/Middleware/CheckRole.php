<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        /** @var \App\Models\Pegawai $user */
        $user = Auth::user();

        // Cek apakah user login dan apakah rolenya ada di daftar yang diizinkan
        if (!$user || ! in_array($user->role, $roles)) {
            abort(403, 'AKSES DITOLAK: Anda tidak memiliki izin.');
        }

        return $next($request);
    }
}
