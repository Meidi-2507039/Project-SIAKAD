<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForcePasswordChangeMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->force_change_password) {
            // Izinkan akses ke halaman profil & logout agar user bisa ganti password
            if (!$request->routeIs('profile.*') && !$request->routeIs('logout')) {
                return redirect()->route('profile.index')
                    ->with('error', 'Anda wajib mengganti password default terlebih dahulu.');
            }
        }

        return $next($request);
    }
}