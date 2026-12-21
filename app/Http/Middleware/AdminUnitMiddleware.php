<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminUnitMiddleware
{
    public function handle(Request $request, Closure $next, ...$units): Response
    {
        $user = Auth::user();

        if (!$user || !in_array($user->role, ['admin', 'super_admin'], true)) {
            abort(403, 'Akses Ditolak: bukan admin.');
        }

        // Super Admin boleh akses semua unit
        if ($user->role === 'super_admin') {
            return $next($request);
        }

        // Admin biasa: cek apakah unit-nya termasuk yang diizinkan
        if (!in_array($user->unit, $units, true)) {
            abort(403, 'Akses Ditolak: unit Anda (' . ($user->unit ?? '-') . ') tidak berwenang di halaman ini.');
        }

        return $next($request);
    }
}