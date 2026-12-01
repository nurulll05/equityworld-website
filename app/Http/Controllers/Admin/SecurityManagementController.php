<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;

class SecurityManagementController extends Controller
{
    public function index()
    {
        // Sesi pengguna yang masih aktif dalam 30 menit terakhir.
        $activeSessionQuery = User::whereNotNull('active_session_id')
            ->whereNotNull('active_session_last_activity')
            ->where('active_session_last_activity', '>', now()->subMinutes(30));

        $activeSessions = (clone $activeSessionQuery)->count();

        $activeSessionUsers = (clone $activeSessionQuery)
            ->orderByDesc('active_session_last_activity')
            ->get([
                'id',
                'name',
                'email',
                'role',
                'active_session_last_activity',
            ]);

        // Jumlah akun yang dinonaktifkan.
        $disabledAccounts = User::where('is_active', false)->count();

        // Jumlah login berhasil hari ini.
        $successfulLogins = AuditLog::where('action', 'Login')
            ->whereDate('created_at', today())
            ->count();

        // Riwayat login dan logout terbaru.
        $recentSecurityActivities = AuditLog::whereIn('action', [
                'Login',
                'Logout',
            ])
            ->latest('created_at')
            ->take(8)
            ->get();

        // Riwayat percobaan login gagal dan ditolak.
        $loginProtectionLogs = AuditLog::whereIn('action', [
                'Login Gagal',
                'Login Ditolak',
            ])
            ->latest('created_at')
            ->take(20)
            ->get();

        // Jumlah login gagal hari ini.
        $failedLoginsToday = AuditLog::where('action', 'Login Gagal')
            ->whereDate('created_at', today())
            ->count();

        // Jumlah login ditolak hari ini.
        $rejectedLoginsToday = AuditLog::where('action', 'Login Ditolak')
            ->whereDate('created_at', today())
            ->count();

        return view('admin.security.index', compact(
            'activeSessions',
            'activeSessionUsers',
            'disabledAccounts',
            'successfulLogins',
            'recentSecurityActivities',
            'loginProtectionLogs',
            'failedLoginsToday',
            'rejectedLoginsToday'
        ));
    }
}
