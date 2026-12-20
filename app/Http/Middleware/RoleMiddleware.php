<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Pastikan pengguna sudah login.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Ambil role pengguna.
        $user = Auth::user();

        $userRole = $user->role;

        // Periksa hak akses menggunakan strict comparison.
        if (!in_array($userRole, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}