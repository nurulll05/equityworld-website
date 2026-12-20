
@extends('layouts.admin')

@section('title', 'Audit Log Sistem')

@section('content')

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-[#101D35]">
                Audit Log Sistem
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Pantau dan telusuri seluruh aktivitas yang terjadi di dalam sistem.
            </p>
        </div>

        <div class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-600 shadow-sm">
            <i class="fas fa-calendar-alt text-slate-400"></i>
            <span>{{ now()->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    
    <!-- STATISTIK AUDIT LOG -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <!-- TOTAL AKTIVITAS -->
        <div class="flex min-h-[120px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 6h13M8 12h13M8 18h13"/>
                    <path d="M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-medium text-slate-500">Total Aktivitas</p>
                <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">
                    {{ number_format($totalActivities, 0, ',', '.') }}
                </h3>
            </div>
        </div>

        <!-- AKTIVITAS HARI INI -->
        <div class="flex min-h-[120px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 7v5l3 2"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-medium text-slate-500">Aktivitas Hari Ini</p>
                <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">
                    {{ number_format($todayActivities, 0, ',', '.') }}
                </h3>
            </div>
        </div>

        <!-- PENGGUNA BERAKTIVITAS -->
        <div class="flex min-h-[120px] items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="10" cy="7" r="4"/>
                    <path d="M20 8v6M17 11h6"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-medium text-slate-500">Pengguna Beraktivitas</p>
                <h3 class="mt-1 text-2xl font-bold tracking-tight text-slate-800">
                    {{ number_format($activeUsers, 0, ',', '.') }}
                </h3>
            </div>
        </div>

    </div>

    {{-- DAFTAR AKTIVITAS --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

        {{-- HEADER TABEL --}}
        <div class="mb-5">
            <h2 class="text-lg font-bold text-[#101D35]">
                Riwayat Aktivitas Sistem
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Daftar aktivitas pengguna yang tercatat dalam sistem.
            </p>
        </div>
           
        <!-- SEARCH & FILTER -->
        <form method="GET"
            action="{{ route('admin.audit-logs.index') }}"
            style="
                display: flex;
                align-items: center;
                gap: 12px;
                width: 100%;
                margin-bottom: 20px;
            ">

            <!-- SEARCH -->
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama, aktivitas, atau modul..."
                style="
                    flex: 2.2 1 300px;
                    min-width: 200px;
                    height: 44px;
                    padding: 0 16px;
                    border: 1px solid #cbd5e1;
                    border-radius: 10px;
                    background: #ffffff;
                    font-size: 14px;
                    outline: none;
                ">

            <!-- FILTER AKTIVITAS -->
            <select name="action"
                onchange="this.form.submit()"
                style="
                    flex: 1 1 140px;
                    min-width: 0;
                    width: 100%;
                    height: 44px;
                    padding: 0 12px;
                    border: 1px solid #cbd5e1;
                    border-radius: 10px;
                    background: #ffffff;
                    font-size: 14px;
                    color: #334155;
                ">
                <option value="">Semua Aktivitas</option>
                <option value="Tambah" @selected(request('action') == 'Tambah')>Tambah</option>
                <option value="Ubah" @selected(request('action') == 'Ubah')>Ubah</option>
                <option value="Hapus" @selected(request('action') == 'Hapus')>Hapus</option>
                <option value="Login" @selected(request('action') == 'Login')>Login</option>
            </select>

            <!-- FILTER MODUL -->
            <select name="module"
                onchange="this.form.submit()"
                style="
                    flex: 1 1 140px;
                    min-width: 0;
                    width: 100%;
                    height: 44px;
                    padding: 0 12px;
                    border: 1px solid #cbd5e1;
                    border-radius: 10px;
                    background: #ffffff;
                    font-size: 14px;
                    color: #334155;
                ">
                <option value="">Semua Modul</option>
                <option value="Pengguna" @selected(request('module') == 'Pengguna')>Pengguna</option>
                <option value="Pelamar" @selected(request('module') == 'Pelamar')>Pelamar</option>
                <option value="Role & Permission" @selected(request('module') == 'Role & Permission')>Role & Permission</option>
                <option value="Autentikasi" @selected(request('module') == 'Autentikasi')>Autentikasi</option>
            </select>

            <!-- FILTER ROLE -->
            <select name="role"
                onchange="this.form.submit()"
                style="
                    flex: 1 1 140px;
                    min-width: 0;
                    width: 100%;
                    height: 44px;
                    padding: 0 12px;
                    border: 1px solid #cbd5e1;
                    border-radius: 10px;
                    background: #ffffff;
                    font-size: 14px;
                    color: #334155;
                ">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') == 'admin')>Admin</option>
                <option value="hrd" @selected(request('role') == 'hrd')>HRD</option>
                <option value="pelamar" @selected(request('role') == 'pelamar')>Pelamar</option>
            </select>

            <!-- RESET -->
            <a href="{{ route('admin.audit-logs.index') }}"
                title="Reset filter"
                aria-label="Reset filter"
                style="
                    flex: 0 0 36px;
                    width: 36px;
                    height: 44px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #64748b;
                ">
                <svg width="21" height="21" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
                    <path d="M3 3v5h5"/>
                </svg>
            </a>

        </form>

        {{-- TABEL --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="border-y border-slate-200 bg-slate-50 text-slate-600">
                    <tr>
                        <th class="whitespace-nowrap px-4 py-3 font-semibold">Waktu</th>
                        <th class="px-4 py-3 font-semibold">Pengguna</th>
                        <th class="px-4 py-3 font-semibold">Aktivitas</th>
                        <th class="px-4 py-3 font-semibold">Modul</th>
                        <th class="px-4 py-3 font-semibold">Role</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($auditLogs as $log)
                        <tr class="transition hover:bg-slate-50">

                            <!-- WAKTU -->
                            <td class="whitespace-nowrap px-4 py-4 text-slate-600">
                                {{ $log->created_at?->translatedFormat('d M Y') ?? '-' }}
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $log->created_at?->format('H:i:s') ?? '-' }}
                                </p>
                            </td>

                            <!-- PENGGUNA -->
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">
                                        {{ strtoupper(substr($log->user_name, 0, 2)) }}
                                    </div>

                                    <div>
                                        <p class="font-medium text-[#101D35]">
                                            {{ $log->user_name }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-slate-400">
                                            {{ $log->user_role }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- AKTIVITAS -->
                            <td class="px-4 py-4">
                                <span class="rounded-full px-3 py-1 text-xs font-medium
                                    {{ $log->action === 'Tambah' ? 'bg-green-50 text-green-700' : '' }}
                                    {{ $log->action === 'Ubah' ? 'bg-blue-50 text-blue-700' : '' }}
                                    {{ $log->action === 'Hapus' ? 'bg-red-50 text-red-700' : '' }}
                                    {{ $log->action === 'Login' ? 'bg-purple-50 text-purple-700' : '' }}">
                                    {{ $log->action }}
                                </span>

                                <p class="mt-2 text-xs text-slate-500">
                                    {{ $log->description ?? '-' }}
                                </p>
                            </td>

                            <!-- MODUL -->
                            <td class="px-4 py-4 text-slate-600">
                                {{ $log->module }}
                            </td>

                            <!-- ROLE -->
                            <td class="px-4 py-4 text-slate-600">
                                {{ ucfirst($log->user_role) }}
                            </td>

                            <!-- DETAIL -->
                            <td class="px-4 py-4 text-center">
                                <button
                                    type="button"
                                    class="audit-detail-button rounded-lg border border-[#34445D] bg-[#101D35] px-3 py-2 text-xs font-medium text-white transition hover:bg-[#1b3154]"
                                    data-user="{{ $log->user_name }}"
                                    data-role="{{ $log->user_role }}"
                                    data-action="{{ $log->action }}"
                                    data-module="{{ $log->module }}"
                                    data-time="{{ $log->created_at?->translatedFormat('d F Y, H:i:s') }}"
                                    data-ip="{{ $log->ip_address ?? '-' }}"
                                    data-description="{{ $log->description ?? '-' }}"
                                    data-old="{{ json_encode($log->old_values, JSON_UNESCAPED_UNICODE) }}"
                                    data-new="{{ json_encode($log->new_values, JSON_UNESCAPED_UNICODE) }}"
                                    data-agent="{{ $log->user_agent ?? '-' }}">
                                    <i class="fas fa-eye mr-1"></i>
                                    Detail
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-slate-400">
                                <i class="fas fa-search mb-3 text-3xl"></i>
                                <p class="text-sm">
                                    Belum ada aktivitas yang tercatat atau data tidak ditemukan.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER --}}
        <div class="mt-4 flex flex-wrap items-center justify-between gap-4 border-t border-slate-200 pt-4">

            <p class="text-xs text-slate-500">
                Menampilkan
                <strong class="text-[#101D35]">
                    {{ $auditLogs->firstItem() ?? 0 }}–{{ $auditLogs->lastItem() ?? 0 }}
                </strong>
                dari
                <strong class="text-[#101D35]">
                    {{ $auditLogs->total() }}
                </strong>
                aktivitas.
            </p>

            <div>
                {{ $auditLogs->links() }}
            </div>

        </div>

    </div>

</div>

{{-- MODAL DETAIL AKTIVITAS --}}
<div
    id="auditDetailModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-[#101D35]/55 p-4"
    onclick="if(event.target === this) closeAuditDetail()"
>
    <div class="max-h-[85vh] w-full max-w-xl overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-2xl">

        {{-- HEADER MODAL --}}
        <div class="sticky top-0 flex items-center justify-between border-b border-slate-200 bg-white px-6 py-4">
            <div>
                <h2 class="text-lg font-bold text-[#101D35]">
                    Detail Aktivitas
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Informasi lengkap aktivitas pengguna.
                </p>
            </div>

            <button
                type="button"
                onclick="closeAuditDetail()"
                aria-label="Tutup detail aktivitas"
                class="border-0 bg-transparent p-2 text-slate-500 transition hover:text-[#101D35]"
            >
                ✕
            </button>
        </div>

        {{-- ISI MODAL --}}
        <div class="space-y-5 bg-slate-50 p-6">

            <div class="grid gap-5 sm:grid-cols-2">

                <div>
                    <p class="text-xs text-slate-500">Pengguna</p>
                    <p id="detailUser" class="mt-1 break-words text-sm font-semibold text-[#101D35]">-</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Jenis Aktivitas</p>
                    <p id="detailAction" class="mt-1 text-sm font-semibold text-[#101D35]">-</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Modul</p>
                    <p id="detailModule" class="mt-1 text-sm font-semibold text-[#101D35]">-</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Waktu Aktivitas</p>
                    <p id="detailTime" class="mt-1 text-sm font-semibold text-[#101D35]">-</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Alamat IP</p>
                    <p id="detailIP" class="mt-1 text-sm font-semibold text-[#101D35]">-</p>
                </div>

            </div>

            <div class="border-t border-slate-200 pt-5">
                <p class="text-xs font-medium text-slate-500">
                    Deskripsi Aktivitas
                </p>
                <p id="detailDescription" class="mt-2 text-sm leading-relaxed text-slate-700">
                    -
                </p>
            </div>

            <div class="rounded-lg border border-slate-200 bg-white p-4">
                <p class="text-xs font-semibold text-[#101D35]">
                    Informasi Perubahan
                </p>
                <p id="detailChanges"
                    class="mt-2 whitespace-pre-wrap break-words text-sm leading-relaxed text-slate-600">
                    -
                </p>
            </div>

        </div>

    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('auditDetailModal');

        document.querySelectorAll('.audit-detail-button').forEach(button => {
            button.addEventListener('click', function () {

                const data = this.dataset;

                document.getElementById('detailUser').textContent =
                    data.user + ' (' + data.role + ')';

                document.getElementById('detailAction').textContent =
                    data.action;

                document.getElementById('detailModule').textContent =
                    data.module;

                document.getElementById('detailTime').textContent =
                    data.time || '-';

                document.getElementById('detailIP').textContent =
                    data.ip || '-';

                document.getElementById('detailDescription').textContent =
                    data.description || '-';

                let changes = 'Tidak ada informasi perubahan data.';

                try {
                    const oldValues = JSON.parse(data.old || 'null');
                    const newValues = JSON.parse(data.new || 'null');

                    if (oldValues || newValues) {
                        changes =
                            'Data sebelum perubahan:\n' +
                            JSON.stringify(oldValues, null, 2) +
                            '\n\nData setelah perubahan:\n' +
                            JSON.stringify(newValues, null, 2);
                    }
                } catch (error) {
                    changes = 'Informasi perubahan tidak dapat ditampilkan.';
                }

                document.getElementById('detailChanges').textContent = changes;

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                document.body.classList.add('overflow-hidden');
            });
        });

        function closeAuditDetail() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        window.closeAuditDetail = closeAuditDetail;

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                closeAuditDetail();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAuditDetail();
            }
        });

    });
</script>

@endsection