<?php

namespace App\Http\Middleware;

use App\Models\Device;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateDevice
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'Device API token is required.',
            ], 401);
        }

        $tokenHash = hash('sha256', $token);

        $device = Device::where('api_token_hash', $tokenHash)->first();

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid device API token.',
            ], 401);
        }

        $device->update([
            'status' => 'ONLINE',
            'last_seen_at' => now(),
        ]);

        $request->attributes->set('authenticated_device', $device);

        return $next($request);
    }
}
