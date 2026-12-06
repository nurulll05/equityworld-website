<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, ...$permissions)
    {
        // Pastikan pengguna sudah login.
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Super Admin memiliki seluruh hak akses.
        if ($user->is_super_admin) {
            return $next($request);
        }

        // Pastikan permission yang diminta tersedia.
        if (empty($permissions)) {
            abort(403, 'Permission belum ditentukan.');
        }

        // Periksa seluruh permission dalam satu query.
        $hasPermission = $user->roles()
            ->whereHas('permissions', function ($query) use ($permissions) {
                $query->whereIn('permissions.slug', $permissions);
            })
            ->exists();

        if (!$hasPermission) {
            abort(403, 'Anda tidak memiliki hak akses untuk fitur ini.');
        }

        return $next($request);
    }
}
