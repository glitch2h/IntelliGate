<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOtsAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('ots.login');
        }

        if (! in_array(Auth::user()->role, ['admin', 'operator'])) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('ots.login');
        }

        $lastActivity = $request->session()->get('ots_last_activity');

        if (
            ! is_numeric($lastActivity) ||
            (now()->timestamp - (int) $lastActivity) > 300
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi OTS telah berakhir. Silakan login kembali.',
                ], 401);
            }

            return redirect()->route('ots.login');
        }

        $request->session()->put('ots_last_activity', now()->timestamp);

        return $next($request);
    }
}