
@extends('layouts.admin')

@section('title', 'Security Management')
@section('page-title', 'Security Management')

@section('content')

<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-xl font-bold text-slate-800">
                Security Management
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Pengelolaan dan pemantauan keamanan sistem Equityworld Futures.
            </p>
        </div>

        <div class="flex w-fit items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-3 py-2">
            <span class="h-2 w-2 rounded-full bg-green-500"></span>
            <span class="text-xs font-semibold text-green-700">
                Security Monitoring
            </span>
        </div>
    </div>

    <!-- TAB SLIDE -->
    <div class="flex w-full justify-center">

        <div class="w-fit max-w-full rounded-full border border-slate-100 bg-white p-1.5 shadow-[0_3px_12px_rgba(15,23,42,0.06)]">

            <div id="securityTabSlider"
                class="flex w-max max-w-full items-center gap-1 overflow-x-auto scroll-smooth [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">

                <button type="button"
                    data-tab="overview"
                    class="security-tab shrink-0 rounded-full !border-0 !outline-none !ring-0 !shadow-none bg-blue-50 px-5 py-2.5 text-sm font-semibold text-blue-600 transition-all duration-200">
                    Security Overview
                </button>

                <button type="button"
                    data-tab="sessions"
                    class="security-tab shrink-0 rounded-full !border-0 !outline-none !ring-0 !shadow-none bg-transparent px-5 py-2.5 text-sm font-medium text-slate-600 transition-all duration-200 hover:bg-blue-100 hover:text-blue-700 hover:shadow-sm">
                    Session Management
                </button>

                <button type="button"
                    data-tab="protection"
                    class="security-tab shrink-0 rounded-full !border-0 !outline-none !ring-0 !shadow-none bg-transparent px-5 py-2.5 text-sm font-medium text-slate-600 transition-all duration-200 hover:bg-blue-100 hover:text-blue-700 hover:shadow-sm">
                    Login Protection
                </button>

            </div>
        </div>

    </div>

    <!-- CONTENT FRAME -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">
     
        <!-- SECURITY OVERVIEW -->
        <section id="security-overview"
            class="security-content space-y-6 p-5 md:p-7">

            <!-- HEADER OVERVIEW -->
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Security Overview
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Ringkasan kondisi keamanan dan aktivitas autentikasi sistem.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-xs font-semibold text-green-700">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    Monitoring Aktif
                </span>
            </div>

            <!-- STATISTIK KEAMANAN -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

                <!-- SESI AKTIF -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium text-slate-500">
                                Sesi Pengguna Aktif
                            </p>
                            <h3 class="mt-3 text-3xl font-bold text-slate-800">
                                {{ number_format($activeSessions, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-500">
                                Aktivitas dalam 30 menit terakhir
                            </p>
                        </div>

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-7 w-7"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="13" rx="2"/>
                                <path d="M8 21h8M12 17v4"/>
                                <path d="M8 9h8M8 13h5"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- LOGIN BERHASIL -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium text-slate-500">
                                Login Berhasil Hari Ini
                            </p>
                            <h3 class="mt-3 text-3xl font-bold text-slate-800">
                                {{ number_format($successfulLogins, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-500">
                                Berdasarkan catatan autentikasi
                            </p>
                        </div>

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-green-50 text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-7 w-7"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M10 17l5-5-5-5"/>
                                <path d="M15 12H3"/>
                                <path d="M12 3h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- AKUN DINONAKTIFKAN -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium text-slate-500">
                                Akun Dinonaktifkan
                            </p>
                            <h3 class="mt-3 text-3xl font-bold text-slate-800">
                                {{ number_format($disabledAccounts, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-500">
                                Akun dengan status tidak aktif
                            </p>
                        </div>

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-orange-50 text-orange-600">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-7 w-7"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                <circle cx="10" cy="7" r="4"/>
                                <path d="m17 8 5 5m0-5-5 5"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIWAYAT AKTIVITAS KEAMANAN -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

                <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Aktivitas Autentikasi Terbaru
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Riwayat login dan logout pengguna.
                        </p>
                    </div>

                    <span class="text-xs font-medium text-slate-500">
                        8 aktivitas terakhir
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[650px] text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Pengguna</th>
                                <th class="px-5 py-4 font-semibold">Aktivitas</th>
                                <th class="px-5 py-4 font-semibold">Alamat IP</th>
                                <th class="px-5 py-4 font-semibold">Waktu</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($recentSecurityActivities as $activity)

                                <tr class="transition hover:bg-slate-50">

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">
                                            {{ $activity->user_name }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ strtoupper($activity->user_role) }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($activity->action === 'Login')
                                            <span class="inline-flex rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                                Login
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                                Logout
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $activity->ip_address ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $activity->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="px-5 py-12 text-center">
                                        <i class="fa-solid fa-shield-halved mb-3 text-2xl text-slate-300"></i>
                                        <p class="font-medium text-slate-600">
                                            Belum ada aktivitas autentikasi.
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            Riwayat login dan logout akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

            </div>

        </section>

        <!-- SESSION MANAGEMENT -->
        <section id="security-sessions"
            class="security-content hidden space-y-6 p-5 md:p-7">

            <!-- HEADER -->
            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Session Management
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Pemantauan pengguna yang sedang masuk ke dalam sistem.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-xs font-semibold text-green-700">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    {{ $activeSessions }} Sesi Aktif
                </span>
            </div>

            <!-- DAFTAR SESI AKTIF -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

                <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Pengguna yang Sedang Aktif
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Daftar sesi dengan aktivitas dalam 30 menit terakhir.
                        </p>
                    </div>

                    <span class="text-xs font-medium text-slate-500">
                        {{ $activeSessionUsers->count() }} pengguna ditemukan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Pengguna</th>
                                <th class="px-5 py-4 font-semibold">Email</th>
                                <th class="px-5 py-4 font-semibold">Role</th>
                                <th class="px-5 py-4 font-semibold">Aktivitas Terakhir</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($activeSessionUsers as $sessionUser)
                                <tr class="transition hover:bg-slate-50">

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">
                                            {{ $sessionUser->name }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $sessionUser->email }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                            {{ strtoupper($sessionUser->role) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $sessionUser->active_session_last_activity?->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            Aktif
                                        </span>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                            <i class="fa-solid fa-desktop text-xl"></i>
                                        </div>

                                        <p class="font-medium text-slate-600">
                                            Belum ada sesi pengguna aktif.
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Sesi pengguna akan muncul ketika pengguna berhasil masuk.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- LOGIN PROTECTION -->
        <section id="security-protection"
            class="security-content hidden space-y-6 p-5 md:p-7">

            <!-- HEADER -->
            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Login Protection
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Pemantauan percobaan login gagal dan aktivitas login yang ditolak oleh sistem.
                </p>
            </div>

            <!-- STATISTIK -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <!-- LOGIN GAGAL -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:border-slate-300 hover:shadow-md">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium text-slate-500">
                                Percobaan Login Gagal Hari Ini
                            </p>
                            <h3 class="mt-3 text-3xl font-bold text-slate-800">
                                {{ number_format($failedLoginsToday, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-500">
                                Email atau kata sandi tidak sesuai
                            </p>
                        </div>

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 3 20 7v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7l8-4Z"/>
                                <path d="M12 8v5"/>
                                <path d="M12 16h.01"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- LOGIN DITOLAK -->
                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-all duration-200 hover:border-slate-300 hover:shadow-md">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-medium text-slate-500">
                                Login Ditolak Hari Ini
                            </p>
                            <h3 class="mt-3 text-3xl font-bold text-slate-800">
                                {{ number_format($rejectedLoginsToday, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-500">
                                Akun nonaktif atau sesi perangkat lain
                            </p>
                        </div>

                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-orange-50 text-orange-600">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="h-6 w-6"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect x="3" y="11" width="18" height="10" rx="2"/>
                                <path d="M7 11V7a5 5 0 0 1 9.5-2"/>
                                <circle cx="12" cy="16" r="1"/>
                                <path d="M12 17v1"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIWAYAT PERCOBAAN LOGIN -->
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white">

                <div class="flex flex-col justify-between gap-2 border-b border-slate-100 px-5 py-4 sm:flex-row sm:items-center">
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Riwayat Percobaan Login
                        </h3>
                        <p class="mt-1 text-xs text-slate-500">
                            Menampilkan maksimal 20 aktivitas login gagal dan ditolak terbaru.
                        </p>
                    </div>

                    <span class="text-xs font-medium text-slate-500">
                        {{ $loginProtectionLogs->count() }} aktivitas ditemukan
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[950px] text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Pengguna</th>
                                <th class="px-5 py-4 font-semibold">Aktivitas</th>
                                <th class="px-5 py-4 font-semibold">Alamat IP</th>
                                <th class="px-5 py-4 font-semibold">Keterangan</th>
                                <th class="px-5 py-4 font-semibold">Waktu</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($loginProtectionLogs as $activity)

                                <tr class="transition hover:bg-slate-50">

                                    <!-- PENGGUNA -->
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-800">
                                            {{ $activity->user_name }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ strtoupper($activity->user_role) }}
                                        </p>
                                    </td>

                                    <!-- AKTIVITAS -->
                                    <td class="px-5 py-4">
                                        @if ($activity->action === 'Login Gagal')
                                            <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">
                                                Login Gagal
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700">
                                                Login Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    <!-- IP ADDRESS -->
                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $activity->ip_address ?? '-' }}
                                    </td>

                                    <!-- KETERANGAN -->
                                    <td class="max-w-xs px-5 py-4 text-slate-600">
                                        {{ $activity->description ?? '-' }}
                                    </td>

                                    <!-- WAKTU -->
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                        {{ $activity->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                                            <i class="fa-solid fa-shield-halved text-xl"></i>
                                        </div>

                                        <p class="font-medium text-slate-600">
                                            Belum ada percobaan login yang tercatat.
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Aktivitas login gagal dan ditolak akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

            </div>

        </section>

    </div>

</div>

@endsection

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {

    const tabs = document.querySelectorAll('.security-tab');
    const contents = document.querySelectorAll('.security-content');
    const slider = document.getElementById('securityTabSlider');

    // FUNGSI MENGAKTIFKAN TAB
    function activateTab(selectedTab, shouldScroll = false) {

        // RESET SEMUA TAB
        tabs.forEach(item => {

            item.classList.remove(
                'bg-blue-50',
                'text-blue-600',
                'font-semibold'
            );

            item.classList.add(
                'bg-transparent',
                'text-slate-600',
                'font-medium'
            );

        });

        // AKTIFKAN TAB TERPILIH
        selectedTab.classList.remove(
            'bg-transparent',
            'text-slate-600',
            'font-medium'
        );

        selectedTab.classList.add(
            'bg-blue-50',
            'text-blue-600',
            'font-semibold'
        );

        // SEMBUNYIKAN SEMUA KONTEN
        contents.forEach(content => {
            content.classList.add('hidden');
        });

        // TAMPILKAN KONTEN TERPILIH
        const selectedContent = document.getElementById(
            'security-' + selectedTab.dataset.tab
        );

        if (selectedContent) {
            selectedContent.classList.remove('hidden');
        }

        // GESER TAB AGAR TERLIHAT
        if (shouldScroll) {
            selectedTab.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
                inline: 'center'
            });
        }
    }

    // EVENT KLIK TAB
    tabs.forEach(tab => {

        tab.addEventListener('click', function () {
            activateTab(this, true);
        });

    });

    // KONDISI AWAL
    const initialTab = document.querySelector(
        '.security-tab[data-tab="overview"]'
    );

    if (initialTab) {
        activateTab(initialTab);
    }

});
</script>
@endpush
