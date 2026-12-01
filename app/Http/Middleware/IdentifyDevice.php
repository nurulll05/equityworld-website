<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class IdentifyDevice
{
    /**
     * Mengidentifikasi perangkat pengguna melalui cookie.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cookieName = 'ewf_device_id';

        // Ambil identitas perangkat dari cookie.
        $deviceId = $request->cookie($cookieName);

        // Jika belum ada, buat identitas perangkat baru.
        if (!$deviceId || !is_string($deviceId)) {
            $deviceId = Str::random(64);

            $request->attributes->set('device_id', $deviceId);

            $response = $next($request);

            // Simpan cookie agar perangkat dapat dikenali kembali.
            return $response->withCookie(
                cookie(
                    $cookieName,
                    $deviceId,
                    60 * 24 * 365,
                    '/',
                    null,
                    $request->isSecure(),
                    true,
                    false,
                    'lax'
                )
            );
        }

        // Simpan identitas perangkat untuk digunakan middleware lain.
        $request->attributes->set('device_id', $deviceId);

        return $next($request);
    }
}
