<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::query();

        // Pencarian berdasarkan nama, aktivitas, modul, dan deskripsi
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('module', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter aktivitas
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter modul
        if ($request->filled('module')) {
            $query->where('module', $request->module);
        }

        // Filter role
        if ($request->filled('role')) {
            $query->where('user_role', $request->role);
        }

        // Statistik
        $totalActivities = AuditLog::count();

        $todayActivities = AuditLog::whereDate(
            'created_at',
            today()
        )->count();

        $activeUsers = AuditLog::whereDate(
            'created_at',
            today()
        )->distinct('user_id')->count('user_id');

        // Data tabel
        $auditLogs = $query
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.audit-logs.index', compact(
            'auditLogs',
            'totalActivities',
            'todayActivities',
            'activeUsers'
        ));
    }
}
