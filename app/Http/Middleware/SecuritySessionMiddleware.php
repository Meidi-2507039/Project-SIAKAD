<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\Response;

class SecuritySessionMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Single Session
            if ($user->active_session_id && $user->active_session_id !== session()->getId()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->with('error', 'Akun ini sedang login di perangkat lain.');
            }

            // Idle Timeout
            $lifetime = (int) config('session.lifetime', 2);
            if ($user->last_activity && Carbon::parse($user->last_activity)->addMinutes($lifetime)->isPast()) {
                $userId = $user->id;
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                \App\Models\User::where('id', $userId)->update(['active_session_id' => null]);
                return redirect()->route('login')->with('error', 'Sesi berakhir karena tidak ada aktivitas.');
            }

            $user->timestamps = false;
            $user->update(['last_activity' => now()]);
        }

        return $next($request);
    }
}