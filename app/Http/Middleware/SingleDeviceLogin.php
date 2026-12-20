<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SingleDeviceLogin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Pastikan akun masih aktif.
        if (!$user->is_active) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')
                ->with('error', 'Akun kamu telah dinonaktifkan. Silakan hubungi administrator.');
        }

        // Ambil identitas perangkat dari middleware IdentifyDevice.
        $deviceId = $request->attributes->get('device_id');

        if (!$deviceId) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')
                ->with('error', 'Identitas perangkat tidak dapat dikenali. Silakan login kembali.');
        }

        // Buat hash identitas perangkat.
        $deviceHash = hash('sha256', $deviceId);

        // Ambil waktu aktivitas terakhir.
        $lastActivity = $user->active_session_last_activity;

        // Periksa batas tidak aktif selama 30 menit.
        if (
            !$lastActivity ||
            $lastActivity->lte(now()->subMinutes(30))
        ) {
            // Lepaskan kunci perangkat yang sudah kedaluwarsa.
            $user->active_session_id = null;
            $user->active_session_last_activity = null;
            $user->save();

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')
                ->with('error', 'Sesi kamu telah berakhir karena tidak ada aktivitas selama 30 menit. Silakan login kembali.');
        }

        // Kompatibilitas untuk sesi lama yang masih menyimpan ID session Laravel.
        // Jika ID session saat ini cocok, ubah ke format hash perangkat.
        $sessionId = $request->session()->getId();

        if (
            $user->active_session_id &&
            hash_equals($user->active_session_id, $sessionId)
        ) {
            $user->active_session_id = $deviceHash;
            $user->active_session_last_activity = now();
            $user->save();
        }

        // Pastikan perangkat yang mengakses sama dengan perangkat terdaftar.
        if (
            !$user->active_session_id ||
            !hash_equals($user->active_session_id, $deviceHash)
        ) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('home')
                ->with('error', 'Akun Anda sedang aktif di perangkat lain. Silakan login kembali dari perangkat yang terdaftar.');
        }

        // Perbarui aktivitas perangkat.
        $user->active_session_last_activity = now();
        $user->save();

        return $next($request);
    }
}
