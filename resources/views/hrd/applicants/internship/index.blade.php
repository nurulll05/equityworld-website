
@php
    /* =========================================
       HRD - PENDAFTAR MAGANG
    ========================================= */

    $user = auth()->user();
    $displayName = $user?->name ?: 'HRD';
    $avatar = strtoupper(substr($displayName, 0, 1));

    $applicantPaginator = $applicantPaginator ?? ($applicants ?? null);

    $isPaginator = is_object($applicantPaginator)
        && method_exists($applicantPaginator, 'getCollection')
        && method_exists($applicantPaginator, 'firstItem')
        && method_exists($applicantPaginator, 'lastItem')
        && method_exists($applicantPaginator, 'total')
        && method_exists($applicantPaginator, 'hasPages');

    if (!isset($applicantRows)) {
        $applicantRows = $isPaginator
            ? $applicantPaginator->getCollection()
            : collect($applicants ?? []);
    }

    $applicantRows = collect($applicantRows);

    $totalInternship = (int) (
        $totalInternship
        ?? $totalApplicants
        ?? ($isPaginator ? $applicantPaginator->total() : $applicantRows->count())
    );

    $totalInternshipPassed = (int) ($totalInternshipPassed ?? $totalPassed ?? 0);
    $totalPending = (int) ($totalPending ?? 0);
    $totalRejected = (int) ($totalRejected ?? $rejectedApplications ?? 0);

    $firstItem = $isPaginator
        ? ($applicantPaginator->firstItem() ?? 0)
        : ($applicantRows->isNotEmpty() ? 1 : 0);

    $lastItem = $isPaginator
        ? ($applicantPaginator->lastItem() ?? 0)
        : $applicantRows->count();

    $totalApplicantRows = $isPaginator
        ? $applicantPaginator->total()
        : $applicantRows->count();

    $applicantBaseUrl = url('/hrd/applicants');

    $selectionScheduleUrl = \Illuminate\Support\Facades\Route::has('hrd.selection.schedule')
        ? route('hrd.selection.schedule')
        : url('/hrd/selection/schedule');

    $selectionResultsUrl = \Illuminate\Support\Facades\Route::has('hrd.selection.results')
        ? route('hrd.selection.results')
        : url('/hrd/selection/results');

    $reportIndexUrl = \Illuminate\Support\Facades\Route::has('hrd.reports.index')
        ? route('hrd.reports.index')
        : url('/hrd/reports');

    $formatDate = function ($value) {
        if (empty($value)) {
            return '-';
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)->translatedFormat('d M Y');
        } catch (\Throwable $e) {
            return (string) $value;
        }
    };

    $getStatusStyle = function ($status) {
        $status = strtolower(trim((string) $status));

        if (in_array($status, ['lolos', 'lulus', 'diterima', 'accepted', 'passed', 'qualified'], true)) {
            return ['label' => 'Diterima', 'class' => 'bg-green-100 text-green-700'];
        }

        if (in_array($status, ['ditolak', 'rejected', 'gagal', 'failed'], true)) {
            return ['label' => 'Ditolak', 'class' => 'bg-red-100 text-red-700'];
        }

        if (in_array($status, ['submitted', 'pending', 'menunggu', 'baru', 'belum_ditinjau'], true)) {
            return ['label' => 'Menunggu', 'class' => 'bg-amber-100 text-amber-700'];
        }

        if (in_array($status, ['diproses', 'proses', 'review', 'screening', 'administrasi', 'tes', 'interview', 'wawancara'], true)) {
            return ['label' => ucwords(str_replace('_', ' ', $status)), 'class' => 'bg-blue-100 text-blue-700'];
        }

        return [
            'label' => $status !== '' ? ucwords(str_replace('_', ' ', $status)) : 'Belum ditinjau',
            'class' => 'bg-slate-100 text-slate-600'
        ];
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pendaftar Magang | Equityworld Futures</title>

    <script src="https://cdn.tailwindcss.com"></script>
<style>
    .hrd-sidebar-scroll { scrollbar-width: none; -ms-overflow-style: none; }
    .hrd-sidebar-scroll::-webkit-scrollbar { display: none; width: 0; height: 0; }
</style>
</head>

<body class="min-h-screen bg-[#f5f7fb] text-[#53657b]">

<div id="appShell" class="min-h-screen w-full">

    {{-- SIDEBAR --}}
    <aside
        class="sidebar fixed inset-y-0 left-0 z-[100] flex h-screen w-[250px] min-w-[250px] flex-col bg-[#0b203c] text-[#dce6f4] shadow-[4px_0_18px_rgba(11,32,60,0.08)] transition-transform duration-300 ease-in-out"
        id="hrdSidebar"
    >
        {{-- BRAND PERUSAHAAN --}}
        <div class="flex min-h-[88px] items-center gap-3 border-b border-[#e8edf4] bg-white px-5">
            <img
                src="{{ asset('images/logo-ewf-transparent.png') }}"
                alt="Logo Equityworld Futures"
                class="block h-12 w-12 shrink-0 object-contain"
            >

            <div>
                <div class="text-[13px] font-extrabold leading-[1.5] text-[#102b50]">
                    PT. Equityworld Futures
                </div>

                <div class="mt-1 text-[9px] text-[#8793a5]">
                    HRD & Recruitment Portal
                </div>
            </div>
        </div>

        <nav class="hrd-sidebar-scroll min-h-0 flex-1 overflow-y-auto px-3 py-5" aria-label="Navigasi HRD">

            <div class="px-3 pb-2 pt-4 text-[9px] font-extrabold tracking-widest text-[#8296b2]">
                MENU UTAMA
            </div>

            <a
                href="{{ route('hrd.dashboard') }}"
                data-nav-link
                class="mb-1 flex min-h-[42px] items-center gap-3 rounded-lg px-3 py-2.5 text-[11px] text-[#c2d0e2] transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></svg>
                <span>Dashboard</span>
            </a>

            <div class="px-3 pb-2 pt-4 text-[9px] font-extrabold tracking-widest text-[#8296b2]">
                MANAJEMEN PROGRAM
            </div>

            <a
                href="{{ route('hrd.programs.internship.index') }}"
                data-nav-link
                class="mb-1 flex min-h-[42px] items-center gap-3 rounded-lg px-3 py-2.5 text-[11px] text-[#c2d0e2] transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="1.5"/><path d="M8 7h8M8 11h8M8 15h5"/></svg>
                <span>Program Magang</span>
            </a>

            <a
                href="{{ route('hrd.programs.vacancies.index') }}"
                data-nav-link
                class="mb-1 flex min-h-[42px] items-center gap-3 rounded-lg px-3 py-2.5 text-[11px] text-[#c2d0e2] transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h3M8 17h7"/></svg>
                <span>Lowongan Pekerjaan</span>
            </a>

            <div class="px-3 pb-2 pt-4 text-[9px] font-extrabold tracking-widest text-[#8296b2]">
                DATA PENDAFTARAN
            </div>

            <a
                href="{{ route('hrd.applicants.internship.index') }}"
                data-nav-link
                aria-current="page"
                class="mb-1 flex min-h-[42px] items-center gap-3 rounded-lg bg-[#f7941d] px-3 py-2.5 text-[11px] font-extrabold text-white shadow-md"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="7" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M17 8h5M19.5 5.5v5"/></svg>
                <span>Pendaftar Magang</span>
                <span class="ml-auto rounded-md bg-white/20 px-2 py-1 text-[9px] font-bold">
                    {{ number_format($totalInternship, 0, ',', '.') }}
                </span>
            </a>

            <a
                href="{{ route('hrd.applicants.staff.index') }}"
                data-nav-link
                class="mb-1 flex min-h-[42px] items-center gap-3 rounded-lg px-3 py-2.5 text-[11px] text-[#c2d0e2] transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="9" cy="7" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M17 11l2 2 4-4"/></svg>
                <span>Pelamar Kerja</span>
            </a>

            <div class="px-3 pb-2 pt-4 text-[9px] font-extrabold tracking-widest text-[#8296b2]">
                PROSES SELEKSI
            </div>

            <a
                href="{{ $selectionScheduleUrl }}"
                data-nav-link
                class="mb-1 flex min-h-[42px] items-center gap-3 rounded-lg px-3 py-2.5 text-[11px] text-[#c2d0e2] transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 10h18M8 14h2M14 14h2M8 17h2"/></svg>
                <span>Jadwal Seleksi</span>
            </a>

            <a
                href="{{ $selectionResultsUrl }}"
                data-nav-link
                class="mb-1 flex min-h-[42px] items-center gap-3 rounded-lg px-3 py-2.5 text-[11px] text-[#c2d0e2] transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/><circle cx="12" cy="12" r="10"/></svg>
                <span>Hasil Seleksi</span>
            </a>

            <div class="px-3 pb-2 pt-4 text-[9px] font-extrabold tracking-widest text-[#8296b2]">
                PELAPORAN
            </div>

            <a
                href="{{ $reportIndexUrl }}"
                data-nav-link
                class="mb-1 flex min-h-[42px] items-center gap-3 rounded-lg px-3 py-2.5 text-[11px] text-[#c2d0e2] transition hover:bg-white/10 hover:text-white"
            >
                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 3h16v18H4zM8 7h8M8 11h8M8 15h8"/></svg>
                <span>Laporan Data Pelamar</span>
            </a>
        </nav>

        {{-- PROFIL HRD --}}
        <div class="shrink-0 border-t border-white/10 p-4">
            <details class="relative">
                <summary class="flex w-full list-none cursor-pointer items-center gap-2 text-white [&::-webkit-details-marker]:hidden">
                    <div class="grid h-[35px] w-[35px] shrink-0 place-items-center rounded-full bg-[#f7941d] font-extrabold text-white">
                        {{ $avatar }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="overflow-hidden text-ellipsis whitespace-nowrap text-[11px] font-bold">
                            {{ $displayName }}
                        </div>
                        <div class="mt-1 text-[9px] text-[#91a5bf]">
                            Human Resource Department
                        </div>
                    </div>

                    <span class="ml-auto">▾</span>
                </summary>

                <div class="absolute bottom-[calc(100%+10px)] left-0 right-0 z-[110] rounded-xl border border-gray-200 bg-white p-3 text-[#102b50] shadow-xl">
                    <div class="flex flex-col gap-1 px-1 pb-3 pt-1 text-[11px]">
                        <strong>Akun HRD</strong>
                        <span class="text-[10px] text-slate-500">{{ $displayName }}</span>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="w-full rounded-lg bg-red-50 p-2.5 text-[11px] font-bold text-red-700 hover:bg-red-100"
                        >
                            ↪ Keluar dari Dashboard
                        </button>
                    </form>
                </div>
            </details>
        </div>
    </aside>

    {{-- OVERLAY MOBILE --}}
    <div
        id="sidebarOverlay"
        class="invisible fixed inset-0 z-[90] hidden bg-[#0b203c]/60 opacity-0 transition-opacity duration-200 lg:hidden"
        aria-hidden="true"
    ></div>

    {{-- MAIN CONTENT --}}
    <main id="hrdMain" class="ml-0 min-h-screen min-w-0 w-full transition-[margin,width] duration-300 lg:ml-[245px] lg:w-[calc(100%-245px)]">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-50 flex min-h-[70px] items-center justify-between border-b border-[#e8edf4] bg-white px-4 min-[761px]:px-7">
            <div class="flex items-center gap-3">
                <button
                    id="mobileToggle"
                    type="button"
                    aria-label="Buka navigasi"
                    aria-controls="hrdSidebar"
                    aria-expanded="false"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-transparent text-[#102b50] transition hover:bg-slate-100"
                >
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div class="text-[11px] text-[#8793a5]">
                    Portal HRD / <strong class="text-[#102b50]">Pendaftar Magang</strong>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a
                    href="{{ $selectionScheduleUrl }}"
                    class="hidden min-h-9 items-center justify-center gap-2 rounded-lg border border-[#f7941d] bg-[#f7941d] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#e7830b] sm:inline-flex"
                >
                    ▦ Agenda Seleksi
                </a>

                <div class="flex items-center gap-2 border-l border-[#e8edf4] pl-3 sm:gap-3 sm:pl-4">
                    <div class="grid h-[35px] w-[35px] place-items-center rounded-lg bg-[#102b50] font-extrabold text-white">
                        {{ $avatar }}
                    </div>

                    <div class="hidden sm:block">
                        <div class="text-[10px] font-bold text-[#102b50]">{{ $displayName }}</div>
                        <div class="mt-1 text-[9px] text-[#8793a5]">Human Resources</div>
                    </div>
                </div>
            </div>
        </header>

        <div class="mx-auto w-full max-w-[1600px] px-[13px] py-5 min-[761px]:px-[29px] min-[761px]:py-[25px]">

            {{-- NOTIFIKASI --}}
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-[11px] leading-relaxed text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-[11px] leading-relaxed text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-[11px] leading-relaxed text-red-700">
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="ml-5 mt-2 list-disc">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- WELCOME --}}
            <section class="mb-6 flex min-h-[135px] items-center justify-between gap-4 rounded-xl bg-gradient-to-r from-[#102b50] to-[#183c68] p-5 text-white min-[761px]:px-7 min-[761px]:py-[26px]">
                <div>
                    <div class="mb-2.5 text-[10px] font-extrabold tracking-widest text-[#ffbd70]">
                        INTERNSHIP MANAGEMENT
                    </div>

                    <h1 class="text-xl font-extrabold sm:text-2xl">
                        Pendaftar Magang
                    </h1>

                    <p class="mt-2 max-w-2xl text-xs leading-relaxed text-blue-100">
                        Pantau data calon peserta magang, informasi pendidikan,
                        periode pelaksanaan, hasil seleksi, serta dokumen administrasi peserta.
                    </p>
                </div>

                <div class="hidden whitespace-nowrap rounded-lg border border-white/20 bg-white/10 px-4 py-3 text-[10px] sm:block">
                    📅 {{ now()->translatedFormat('d F Y') }}
                </div>
            </section>

            {{-- STATISTIK --}}
            <section class="mb-6">
                <div class="mb-4">
                    <h2 class="text-sm font-extrabold text-[#102b50]">
                        Ringkasan Pendaftaran Magang
                    </h2>
                    <p class="mt-1 text-xs text-gray-500">
                        Statistik calon peserta magang berdasarkan status pendaftaran.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-4">

                    <article class="min-w-0 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium leading-5 text-gray-500">
                            Total Pendaftar Magang
                        </p>
                        <p class="mt-2 text-3xl font-extrabold text-[#102b50]">
                            {{ number_format($totalInternship, 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-[10px] text-gray-400">
                            Seluruh peserta yang mendaftar.
                        </p>
                    </article>

                    <article class="min-w-0 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium leading-5 text-gray-500">
                            Menunggu Peninjauan
                        </p>
                        <p class="mt-2 text-3xl font-extrabold text-[#102b50]">
                            {{ number_format($totalPending, 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-[10px] text-gray-400">
                            Pendaftaran yang belum ditinjau.
                        </p>
                    </article>

                    <article class="min-w-0 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium leading-5 text-gray-500">
                            Peserta Diterima
                        </p>
                        <p class="mt-2 text-3xl font-extrabold text-[#102b50]">
                            {{ number_format($totalInternshipPassed, 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-[10px] text-gray-400">
                            Peserta yang dinyatakan lolos.
                        </p>
                    </article>

                    <article class="min-w-0 rounded-xl border border-gray-100 bg-white p-4 shadow-sm">
                        <p class="text-xs font-medium leading-5 text-gray-500">
                            Peserta Ditolak
                        </p>
                        <p class="mt-2 text-3xl font-extrabold text-[#102b50]">
                            {{ number_format($totalRejected, 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-[10px] text-gray-400">
                            Peserta yang tidak lolos seleksi.
                        </p>
                    </article>

                </div>
            </section>

            {{-- TABEL PENDAFTAR --}}
            <section class="mb-6 min-w-0 rounded-xl border border-[#e8edf4] bg-white p-5 shadow-sm">

                <div class="mb-5 flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-[#102b50]">
                            Daftar Pendaftar Magang
                        </h2>
                        <p class="mt-1 text-xs leading-relaxed text-[#8793a5]">
                            Data identitas dan pendidikan calon peserta magang.
                        </p>
                    </div>

                    <span class="whitespace-nowrap text-[9px] font-extrabold text-[#e88918]">
                        INTERNSHIP APPLICANTS
                    </span>
                </div>

                {{-- FILTER --}}
                <form
                    id="internshipFilterForm"
                    method="GET"
                    action="{{ route('hrd.applicants.internship.index') }}"
                    class="mb-5 flex w-full flex-col gap-3 md:flex-row md:items-center"
                >
                    <div class="w-full md:w-[360px] md:flex-none">
                        <input
                            type="text"
                            id="internshipSearch"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari nama, email, telepon, atau institusi..."
                            autocomplete="off"
                            class="h-[42px] w-full rounded-xl border-2 border-gray-300 bg-white px-4 text-sm text-gray-700 outline-none transition placeholder:text-gray-400 focus:border-orange-400 focus:ring-2 focus:ring-orange-100"
                        >
                    </div>

                    <div class="w-full md:w-[230px] md:flex-none">
                        <select
                            id="internshipStatus"
                            name="status"
                            class="h-[42px] w-full rounded-xl border-2 border-gray-300 bg-white px-4 text-sm text-gray-700 outline-none transition focus:border-orange-400 focus:ring-2 focus:ring-orange-100"
                        >
                            <option value="">Semua Status</option>
                            @foreach([
                                'submitted' => 'Menunggu',
                                'diproses' => 'Diproses',
                                'lolos' => 'Diterima',
                                'ditolak' => 'Ditolak'
                            ] as $value => $label)
                                <option
                                    value="{{ $value }}"
                                    {{ request('status') === $value ? 'selected' : '' }}
                                >
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <a
                        href="{{ route('hrd.applicants.internship.index') }}"
                        title="Reset filter"
                        aria-label="Reset filter"
                        class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-lg text-gray-600 transition hover:bg-orange-50 hover:text-orange-500"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M3 12a9 9 0 1 0 2.64-6.36L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                    </a>
                </form>

                {{-- DATA TABEL --}}
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[850px] border-collapse text-left text-[13px] text-[#53657b]">
                        <thead>
                            <tr class="bg-[#f7f9fc] text-xs font-extrabold text-[#8592a5]">
                                <th class="whitespace-nowrap border-b border-[#e8edf4] px-3 py-3">NO.</th>
                                <th class="whitespace-nowrap border-b border-[#e8edf4] px-3 py-3">NAMA PESERTA</th>
                                <th class="whitespace-nowrap border-b border-[#e8edf4] px-3 py-3">EMAIL</th>
                                <th class="whitespace-nowrap border-b border-[#e8edf4] px-3 py-3">INSTITUSI</th>
                                <th class="whitespace-nowrap border-b border-[#e8edf4] px-3 py-3">KATEGORI</th>
                                <th class="whitespace-nowrap border-b border-[#e8edf4] px-3 py-3">PERIODE MAGANG</th>
                                <th class="whitespace-nowrap border-b border-[#e8edf4] px-3 py-3">STATUS</th>
                                <th class="w-24 border-b border-[#e8edf4] px-3 py-3 text-center">AKSI</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($applicantRows as $index => $applicant)
                                @php
                                    $applicantId = data_get($applicant, 'id');

                                    $applicantName = data_get($applicant, 'full_name')
                                        ?: data_get($applicant, 'name')
                                        ?: ('Peserta #' . $applicantId);

                                    $institution = data_get($applicant, 'institution')
                                        ?: data_get($applicant, 'university')
                                        ?: data_get($applicant, 'school_name')
                                        ?: '-';

                                    $statusData = $getStatusStyle(data_get($applicant, 'status'));
                                @endphp

                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="border-b border-[#edf0f5] px-3 py-3">
                                        {{ $firstItem + $index }}
                                    </td>

                                    <td class="min-w-[160px] border-b border-[#edf0f5] px-3 py-3">
                                        <div class="text-sm font-bold text-[#102b50]">
                                            {{ $applicantName }}
                                        </div>
                                    </td>

                                    <td class="max-w-[190px] break-words border-b border-[#edf0f5] px-3 py-3">
                                        {{ data_get($applicant, 'email') ?: '-' }}
                                    </td>

                                    <td class="max-w-[160px] border-b border-[#edf0f5] px-3 py-3">
                                        {{ $institution }}
                                    </td>

                                    <td class="max-w-[150px] border-b border-[#edf0f5] px-3 py-3">
                                        {{ data_get($applicant, 'internship_category') ?: '-' }}
                                    </td>

                                    <td class="whitespace-nowrap border-b border-[#edf0f5] px-3 py-3">
                                        {{ $formatDate(data_get($applicant, 'internship_start_date')) }}
                                        <span class="mt-1 block text-xs text-[#9aa5b3]">
                                            s.d. {{ $formatDate(data_get($applicant, 'internship_end_date')) }}
                                        </span>
                                    </td>

                                    <td class="border-b border-[#edf0f5] px-3 py-3">
                                        <span class="inline-block whitespace-nowrap rounded-md px-2.5 py-1.5 text-xs font-bold {{ $statusData['class'] }}">
                                            {{ $statusData['label'] }}
                                        </span>
                                    </td>

                                    <td class="border-b border-[#edf0f5] px-3 py-3 text-center">
                                        <button
                                            type="button"
                                            class="inline-flex min-h-8 items-center justify-center rounded-lg bg-[#f7941d] px-3 py-2 text-xs font-bold text-white transition hover:bg-[#e7830b]"
                                            onclick="showInternshipApplicant({{ (int) $applicantId }})"
                                        >
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-3 py-10 text-center">
                                        <div class="rounded-lg border border-dashed border-[#dce3ed] bg-[#f8f9fc] px-4 py-9">
                                            <strong class="mb-2 block text-sm text-[#102b50]">
                                                Belum Ada Pendaftar Magang
                                            </strong>
                                            <p class="text-xs leading-relaxed text-[#8793a5]">
                                                Data peserta magang akan muncul setelah pendaftaran berhasil dikirim melalui website.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- PAGINATION --}}
                <div class="mt-1 border-t border-[#e8edf4] pt-3 text-[13px] text-[#98a4b3]">
                    Menampilkan {{ $firstItem }}
                    sampai {{ $lastItem }}
                    dari {{ $totalApplicantRows }}
                    peserta magang.
                </div>

                @if($isPaginator && $applicantPaginator->hasPages())
                    <div class="mt-5 flex justify-end overflow-x-auto">
                        {{ $applicantPaginator->withQueryString()->links() }}
                    </div>
                @endif
            </section>

            {{-- FOOTER --}}
            <footer class="flex justify-between gap-3 rounded-lg bg-[#eaf1ff] px-4 py-3 text-xs leading-relaxed text-[#627895] max-[760px]:flex-col">
                <div>
                    <strong class="text-[#102b50]">PT. Equityworld Futures</strong>
                    <br>
                    Human Resource & Recruitment Management
                </div>

                <div>
                    Modul Pendaftar Magang
                    <br>
                    Sistem Informasi Rekrutmen
                </div>
            </footer>
        </div>
    </main>
</div>


{{-- NOTIFIKASI POP-UP TENGAH --}}
<div
    id="hrdToast"
    class="pointer-events-none fixed left-1/2 top-1/2 z-[20000] hidden w-[90%] max-w-sm -translate-x-1/2 -translate-y-1/2 scale-95 rounded-xl border border-green-200 bg-white px-5 py-4 opacity-0 shadow-2xl transition-all duration-300"
    role="status"
    aria-live="polite"
>
    <div class="flex items-center gap-3">
        <div
            id="hrdToastIcon"
            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-xl font-bold text-green-600"
        >
            ✓
        </div>

        <div class="text-left">
            <p id="hrdToastTitle" class="text-sm font-bold text-[#102b50]">
                Berhasil!
            </p>

            <p id="hrdToastMessage" class="mt-1 text-xs text-slate-500">
                Perubahan berhasil disimpan.
            </p>
        </div>
    </div>
</div>

{{-- MODAL DETAIL PESERTA --}}
<div
    id="internshipDetailModal"
    class="fixed inset-0 z-[9999] hidden overflow-y-auto bg-[#0b203c]/75 px-4 py-5 backdrop-blur-sm"
>
    <div class="mx-auto my-5 w-full max-w-[1100px] rounded-xl bg-white p-5 shadow-2xl max-[760px]:my-2.5 max-[760px]:p-4">

        <div class="mb-5 flex items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-[#102b50]">
                    Detail Pendaftar Magang
                </h2>
                <p class="mt-1 text-xs leading-relaxed text-[#8793a5]">
                    Informasi lengkap calon peserta magang.
                </p>
            </div>

            <button
                type="button"
                onclick="closeInternshipDetail()"
                aria-label="Tutup modal"
                class="grid h-[35px] w-[35px] place-items-center rounded-lg border border-[#e8edf4] bg-white text-[17px] text-[#102b50] hover:bg-slate-50"
            >
                ✕
            </button>
        </div>

        <div id="internshipDetailContent" class="p-8 text-center text-sm text-slate-500">
            Memuat data peserta...
        </div>
    </div>
</div>

{{-- MODAL PREVIEW DOKUMEN --}}
<div
    id="internshipDocumentModal"
    class="fixed inset-0 z-[10000] hidden items-center justify-center bg-[#0b203c]/85 p-3 backdrop-blur-sm"
>
    <div
        id="internshipDocumentPanel"
        class="flex max-h-[94vh] w-fit max-w-[96vw] flex-col overflow-hidden rounded-xl bg-white shadow-2xl"
    >
        {{-- HEADER --}}
        <div class="flex shrink-0 items-center justify-between gap-3 border-b border-slate-200 px-4 py-3">
            <div class="min-w-0">
                <h3
                    id="documentPreviewTitle"
                    class="truncate text-sm font-extrabold text-[#102b50]"
                >
                    Preview Dokumen
                </h3>

                <p class="mt-1 text-[10px] text-slate-500">
                    Pratinjau dokumen peserta magang
                </p>
            </div>

            <button
                type="button"
                onclick="closeInternshipDocument()"
                class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-slate-200 text-lg text-slate-600 hover:bg-slate-100"
                aria-label="Tutup preview"
            >
                ✕
            </button>
        </div>

        {{-- AREA PREVIEW --}}
        <div
            id="internshipDocumentArea"
            class="flex items-center justify-center overflow-auto bg-slate-200 p-3"
        >
            {{-- PREVIEW GAMBAR --}}
            <img
                id="internshipDocumentImage"
                src=""
                alt="Pratinjau dokumen"
                class="hidden max-h-[82vh] max-w-[92vw] h-auto w-auto object-contain"
            >

            {{-- PREVIEW PDF --}}
            <iframe
                id="internshipDocumentFrame"
                title="Preview dokumen PDF"
                src="about:blank"
                class="hidden border-0 bg-white"
                style="width: 92vw; height: 82vh;"
            ></iframe>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    const element = id => document.getElementById(id);

    // FUNGSI NOTIFIKASI POP-UP
    let toastTimer = null;

    function showHrdToast(message, type = 'success') {
        const toast = element('hrdToast');
        const icon = element('hrdToastIcon');
        const title = element('hrdToastTitle');
        const text = element('hrdToastMessage');

        if (!toast) return;

        clearTimeout(toastTimer);

        const isSuccess = type === 'success';

        icon.textContent = isSuccess ? '✓' : '!';

        icon.className = isSuccess
            ? 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-xl font-bold text-green-600'
            : 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-xl font-bold text-red-600';

        title.textContent = isSuccess ? 'Berhasil!' : 'Gagal!';
        text.textContent = message;

        toast.classList.remove('hidden');

        requestAnimationFrame(() => {
            toast.classList.remove('scale-95', 'opacity-0');
            toast.classList.add('scale-100', 'opacity-100');
        });

        toastTimer = setTimeout(() => {
            toast.classList.remove('scale-100', 'opacity-100');
            toast.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                toast.classList.add('hidden');
            }, 300);
        }, 3000);
    }

    const shell = element('appShell');
    const sidebar = element('hrdSidebar');
    const overlay = element('sidebarOverlay');
    const toggle = element('mobileToggle');
    const main = element('hrdMain');

    const detailModal = element('internshipDetailModal');
    const detailContent = element('internshipDetailContent');

    const documentModal = element('internshipDocumentModal');
    const documentFrame = element('internshipDocumentFrame');
    const documentTitle = element('documentPreviewTitle');

    const applicantBaseUrl = @json($applicantBaseUrl);
    const desktopQuery = window.matchMedia('(min-width: 1024px)');

    function escapeHtml(value) {
        return String(value ?? '-').replace(/[&<>"']/g, character => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
        }[character]));
    }

    function openSidebar() {
        if (!sidebar || desktopQuery.matches) return;
        sidebar.classList.remove('-translate-x-full');
        sidebar.classList.add('translate-x-0');
        overlay?.classList.remove('hidden', 'invisible', 'opacity-0');
        overlay?.classList.add('block', 'visible', 'opacity-100');
        toggle?.setAttribute('aria-expanded', 'true');
        toggle?.setAttribute('aria-label', 'Tutup navigasi');
    }

    function closeSidebar() {
        if (!sidebar) return;
        if (!desktopQuery.matches) {
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            overlay?.classList.add('hidden', 'invisible', 'opacity-0');
            overlay?.classList.remove('block', 'visible', 'opacity-100');
        }
        toggle?.setAttribute('aria-expanded', 'false');
        toggle?.setAttribute('aria-label', 'Buka navigasi');
    }

    function toggleDesktopSidebar() {
        if (!sidebar || !main || !shell) return;
        const collapsed = shell.classList.toggle('sidebar-collapsed');
        sidebar.classList.toggle('lg:translate-x-0', !collapsed);
        sidebar.classList.toggle('lg:-translate-x-full', collapsed);
        main.classList.toggle('lg:ml-0', collapsed);
        main.classList.toggle('lg:ml-[245px]', !collapsed);
        main.classList.toggle('lg:w-full', collapsed);
        main.classList.toggle('lg:w-[calc(100%-245px)]', !collapsed);
        toggle?.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        toggle?.setAttribute('aria-label', collapsed ? 'Buka navigasi' : 'Tutup navigasi');
    }

    toggle?.addEventListener('click', () => {
        if (desktopQuery.matches) {
            toggleDesktopSidebar();
        } else if (sidebar?.classList.contains('translate-x-0')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay?.addEventListener('click', closeSidebar);
    sidebar?.querySelectorAll('[data-nav-link]').forEach(link => {
        link.addEventListener('click', () => {
            if (!desktopQuery.matches) closeSidebar();
        });
    });

    desktopQuery.addEventListener('change', event => {
        shell?.classList.remove('sidebar-collapsed');
        if (event.matches) {
            sidebar?.classList.remove('-translate-x-full', 'translate-x-0', 'lg:-translate-x-full');
            sidebar?.classList.add('lg:translate-x-0');
            overlay?.classList.add('hidden', 'invisible', 'opacity-0');
            overlay?.classList.remove('block', 'visible', 'opacity-100');
            main?.classList.remove('lg:ml-0', 'lg:w-full');
            main?.classList.add('lg:ml-[245px]', 'lg:w-[calc(100%-245px)]');
            toggle?.setAttribute('aria-expanded', 'true');
        } else {
            sidebar?.classList.add('-translate-x-full');
            sidebar?.classList.remove('translate-x-0', 'lg:translate-x-0', 'lg:-translate-x-full');
            main?.classList.remove('lg:ml-0', 'lg:ml-[245px]', 'lg:w-full', 'lg:w-[calc(100%-245px)]');
            main?.classList.add('ml-0', 'w-full');
            closeSidebar();
        }
    });

    // MENGAMBIL DETAIL PESERTA
    async function fetchInternshipApplicant(id) {
        const response = await fetch(
            `${applicantBaseUrl}/${encodeURIComponent(id)}`,
            {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }
        );

        if (!response.ok) {
            throw new Error(`Gagal mengambil data peserta. HTTP ${response.status}`);
        }

        const result = await response.json();
        const applicant = result?.data || result?.applicant || null;

        if (result?.success === false || !applicant?.id) {
            throw new Error(
                result?.message ||
                'Data peserta tidak ditemukan atau format respons tidak sesuai.'
            );
        }

        return applicant;
    }

    // MENAMPILKAN DETAIL PESERTA
    window.showInternshipApplicant = async function (id) {
        if (!detailModal || !detailContent) {
            alert('Modal detail peserta tidak ditemukan.');
            return;
        }

        detailModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        detailContent.className = 'p-8 text-center text-sm text-slate-500';
        detailContent.textContent = 'Memuat data peserta...';

        try {
            const applicant = await fetchInternshipApplicant(id);

            const detailGroups = [
                {
                    title: 'A. Identitas Pribadi',
                    fields: [
                        ['Nama Lengkap', applicant.full_name],
                        ['Email', applicant.email],
                        ['Nomor Telepon', applicant.phone],
                        ['Tempat Lahir', applicant.birth_place],
                        ['Tanggal Lahir', applicant.birth_date],
                        ['Jenis Kelamin', applicant.gender],
                        ['Alamat Lengkap', applicant.address]
                    ]
                },
                {
                    title: 'B. Informasi Pendidikan',
                    fields: [
                        ['Institusi', applicant.institution || applicant.university || applicant.school_name],
                        ['Jurusan', applicant.major],
                        ['Semester', applicant.semester],
                        ['NPM/NIS', applicant.npm]
                    ]
                },
                {
                    title: 'C. Informasi Magang',
                    fields: [
                        ['Kategori Magang', applicant.internship_category],
                        ['Tanggal Mulai Magang', applicant.internship_start_date],
                        ['Tanggal Selesai Magang', applicant.internship_end_date],
                        ['Cabang', applicant.branch],
                        ['Posisi', applicant.position],
                        ['Tanggal Pendaftaran', applicant.created_at]
                    ]
                }
            ];

            let html = '<div class="my-5 space-y-6 text-left">';

            detailGroups.forEach(group => {
                html += `
                    <section>
                        <h3 class="mb-3 border-b border-[#e8edf4] pb-2 text-sm font-extrabold text-[#102b50]">
                            ${escapeHtml(group.title)}
                        </h3>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 ${group.title === 'B. Informasi Pendidikan' ? 'xl:grid-cols-4' : 'xl:grid-cols-3'}">
                `;

                group.fields.forEach(([label, value]) => {
                    html += `
                        <div class="min-w-0 rounded-lg border border-[#e8edf4] bg-[#f8f9fc] p-3 ${label === 'Alamat Lengkap' ? 'sm:col-span-2 xl:col-span-3' : ''}">
                            <strong class="mb-1.5 block text-xs font-bold text-[#102b50]">
                                ${escapeHtml(label)}
                            </strong>

                            <p class="break-words text-sm leading-relaxed text-slate-500">
                                ${escapeHtml(value || '-')}
                            </p>
                        </div>
                    `;
                });

                html += `
                        </div>
                    </section>
                `;
            });

            // D. DOKUMEN PESERTA
            const documents = [
                {
                    key: 'cv',
                    label: 'Curriculum Vitae (CV)',
                    path: applicant.cv_path
                },
                {
                    key: 'cover-letter',
                    label: 'Surat Pengantar Sekolah / Kampus',
                    path: applicant.cover_letter_path
                },
                {
                    key: 'identity',
                    label: 'Dokumen Identitas',
                    path: applicant.identity_path
                },
                {
                    key: 'photo',
                    label: 'Pas Foto Terbaru',
                    path: applicant.photo_path
                }
            ];

            // Mengambil dokumen pendukung
            let supportingDocuments = applicant.supporting_documents;

            if (typeof supportingDocuments === 'string') {
                try {
                    supportingDocuments = JSON.parse(supportingDocuments);
                } catch (error) {
                    supportingDocuments = [];
                }
            }

            if (!Array.isArray(supportingDocuments)) {
                supportingDocuments = [];
            }

            // Membuat satu bagian dokumen peserta
            html += `
                <section>
                    <h3 class="mb-3 border-b border-[#e8edf4] pb-2 text-sm font-extrabold text-[#102b50]">
                        D. Dokumen Peserta
                    </h3>

                    <p class="mb-4 text-xs text-[#8793a5]">
                        Daftar dokumen wajib dan dokumen pendukung yang diunggah peserta.
                    </p>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            `;

            // Menampilkan empat dokumen wajib
            documents.forEach(item => {
                html += `
                    <div class="flex min-w-0 items-center justify-between gap-3 rounded-lg border border-[#e8edf4] bg-[#f8f9fc] p-3">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-[#102b50]">
                                ${escapeHtml(item.label)}
                            </p>

                            <p class="mt-1 text-xs ${item.path ? 'text-green-600' : 'text-red-500'}">
                                ${item.path ? 'Dokumen tersedia' : 'Belum diunggah'}
                            </p>
                        </div>

                        ${
                            item.path
                            ? `
                                <button
                                    type="button"
                                    data-document-key="${escapeHtml(item.key)}"
                                    data-document-label="${escapeHtml(item.label)}"
                                    data-document-path="${escapeHtml(item.path)}"
                                    class="preview-document-btn shrink-0 rounded-lg bg-[#f7941d] px-3 py-2 text-xs font-bold text-white hover:bg-[#e7830b]">
                                    Lihat
                                </button>
                            `
                            : `
                                <span class="shrink-0 rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-500">
                                    Tidak tersedia
                                </span>
                            `
                        }
                    </div>
                `;
            });

            // Menampilkan dokumen pendukung jika tersedia
            if (supportingDocuments.length > 0) {
                html += `
                    <div class="sm:col-span-2 mt-2">
                        <h4 class="mb-3 text-xs font-extrabold text-[#102b50]">
                            Dokumen Pendukung (Opsional)
                        </h4>

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                `;

                supportingDocuments.forEach((document, index) => {
                    if (!document) return;

                    html += `
                        <div class="flex min-w-0 items-center justify-between gap-3 rounded-lg border border-[#e8edf4] bg-[#f8f9fc] p-3">
                            <span class="text-sm font-bold text-[#102b50]">
                                Dokumen Pendukung ${index + 1}
                            </span>

                            <button
                                type="button"
                                data-supporting-index="${index}"
                                data-document-label="Dokumen Pendukung ${index + 1}"
                                class="preview-supporting-btn shrink-0 rounded-lg bg-[#f7941d] px-3 py-2 text-xs font-bold text-white hover:bg-[#e7830b]">
                                Lihat
                            </button>
                        </div>
                    `;
                });

                html += `
                        </div>
                    </div>
                `;
            } else {
                html += `
                    <p class="sm:col-span-2 rounded-lg bg-slate-50 p-3 text-xs text-slate-500">
                        Tidak ada dokumen pendukung yang diunggah.
                    </p>
                `;
            }

            // E. STATUS PENDAFTARAN
            const statusLabels = {
                submitted: 'Menunggu',
                pending: 'Menunggu',
                diproses: 'Diproses',
                lolos: 'Diterima',
                lulus: 'Diterima',
                diterima: 'Diterima',
                accepted: 'Diterima',
                passed: 'Diterima',
                qualified: 'Diterima',
                ditolak: 'Ditolak',
                rejected: 'Ditolak'
            };

            let currentStatus = String(applicant.status || 'submitted').toLowerCase();

            let isAccepted = [
                'lolos',
                'lulus',
                'diterima',
                'accepted',
                'passed',
                'qualified'
            ].includes(currentStatus);

            // STATUS LoA DAN SERTIFIKAT
            let loaIssued = Boolean(applicant.loa_issued);
            let certificateIssued = Boolean(applicant.certificate_issued);

            const internshipEndDate = applicant.internship_end_date
                ? new Date(applicant.internship_end_date + 'T00:00:00')
                : null;

            const todayDate = new Date();
            todayDate.setHours(0, 0, 0, 0);

            const daysUntilEnd = internshipEndDate
                ? Math.round((internshipEndDate - todayDate) / 86400000)
                : null;

            let canIssueCertificate =
                isAccepted &&
                internshipEndDate !== null &&
                daysUntilEnd <= 7;

            html += `
                <section>
                    <h3 class="mb-3 border-b border-[#e8edf4] pb-2 text-sm font-extrabold text-[#102b50]">
                        E. Status Pendaftaran
                    </h3>

                    <div class="rounded-lg border border-[#e8edf4] bg-[#f8f9fc] p-4">
                        <p class="mb-3 text-xs text-[#8793a5]">
                            Status peserta saat ini:
                            <strong
                                id="currentInternshipStatus"
                                class="font-extrabold text-[#102b50]"
                            >
                                ${escapeHtml(statusLabels[currentStatus] || currentStatus)}
                            </strong>
                        </p>

                        <label for="detailInternshipStatus" class="mb-2 block text-xs font-bold text-[#102b50]">
                            Ubah status peserta
                        </label>

                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                            <select
                                id="detailInternshipStatus"
                                class="min-h-10 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 outline-none focus:border-orange-400 sm:max-w-xs"
                            >
                                <option value="submitted" ${currentStatus === 'submitted' ? 'selected' : ''}>Menunggu</option>
                                <option value="diproses" ${currentStatus === 'diproses' ? 'selected' : ''}>Diproses</option>
                                <option value="lolos" ${currentStatus === 'lolos' ? 'selected' : ''}>Diterima</option>
                                <option value="ditolak" ${currentStatus === 'ditolak' ? 'selected' : ''}>Ditolak</option>
                            </select>

                            <button
                                type="button"
                                id="saveInternshipStatus"
                                class="min-h-10 rounded-lg bg-[#f7941d] px-5 py-2 text-xs font-bold text-white transition hover:bg-[#e7830b]"
                            >
                                Simpan Status
                            </button>
                        </div>
                    </div>
                </section>

                <!-- F. LETTER OF ACCEPTANCE -->
                <section>
                    <h3 class="mb-3 border-b border-[#e8edf4] pb-2 text-sm font-extrabold text-[#102b50]">
                        F. Letter of Acceptance
                    </h3>

                    <div class="flex flex-col gap-4 rounded-lg border border-[#e8edf4] bg-[#f8f9fc] p-4 sm:flex-row sm:items-center sm:justify-between">

                        <div class="flex items-center gap-3">
                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-lg border border-[#e8edf4] bg-white text-2xl">
                                📄
                            </div>

                            <div>
                                <p class="text-sm font-bold text-[#102b50]">
                                    Letter of Acceptance
                                </p>

                                <p id="loaDescription" class="mt-1 text-xs text-slate-500">
                                    ${
                                        loaIssued
                                            ? 'LoA sudah diterbitkan.'
                                            : !isAccepted
                                                ? 'LoA hanya tersedia untuk peserta yang diterima.'
                                                : 'LoA siap diterbitkan.'
                                    }
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            id="publishLoaButton"
                            ${!isAccepted || loaIssued ? 'disabled' : ''}
                            class="inline-flex w-fit self-start min-h-10 items-center justify-center gap-2 rounded-lg px-5 py-2 text-xs font-bold transition ${
                                !isAccepted || loaIssued
                                    ? 'cursor-not-allowed bg-gray-200 text-gray-500'
                                    : 'bg-[#102b50] text-white hover:bg-[#183c68]'
                            }"
                        >
                            ${loaIssued ? 'LoA Sudah Diterbitkan' : 'Terbitkan LoA'}
                        </button>

                    </div>
                </section>

                <!-- G. SERTIFIKAT MAGANG -->
                <section>
                    <h3 class="mb-3 border-b border-[#e8edf4] pb-2 text-sm font-extrabold text-[#102b50]">
                        G. Sertifikat Magang
                    </h3>

                    <div class="flex flex-col gap-4 rounded-lg border border-[#e8edf4] bg-[#f8f9fc] p-4 sm:flex-row sm:items-center sm:justify-between">

                        <div class="flex items-center gap-3">
                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-lg border border-[#e8edf4] bg-white text-2xl">
                                🏅
                            </div>

                            <div>
                                <p class="text-sm font-bold text-[#102b50]">
                                    Sertifikat Magang
                                </p>

                                <p id="certificateDescription"
                                   class="mt-1 text-xs text-slate-500">
                                    ${
                                        certificateIssued
                                            ? 'Sertifikat sudah diterbitkan.'
                                            : !isAccepted
                                                ? 'Sertifikat hanya tersedia untuk peserta yang diterima.'
                                                : !internshipEndDate
                                                    ? 'Tanggal selesai magang belum tersedia.'
                                                    : canIssueCertificate
                                                        ? 'Sertifikat sudah dapat diterbitkan.'
                                                        : 'Sertifikat dapat diterbitkan mulai H-7.'
                                    }
                                </p>
                            </div>
                        </div>

                        <button
                            type="button"
                            id="publishCertificateButton"
                            ${(certificateIssued || !canIssueCertificate) ? 'disabled' : ''}
                            class="inline-flex min-h-10 items-center justify-center rounded-lg px-4 py-2 text-xs font-bold transition ${
                                !certificateIssued && canIssueCertificate
                                    ? 'bg-[#f7941d] text-white hover:bg-[#e7830b]'
                                    : 'cursor-not-allowed bg-gray-200 text-gray-400'
                            }"
                        >
                            ${
                                certificateIssued
                                    ? 'Sertifikat Sudah Diterbitkan'
                                    : canIssueCertificate
                                        ? 'Terbitkan Sertifikat'
                                        : 'Belum Waktunya Terbit'
                            }
                        </button>

                    </div>
                </section>
            `;

            // Menutup pembungkus utama detail
            html += `</div>`;

            detailContent.className = 'text-left';
            detailContent.innerHTML = html;

            // SIMPAN STATUS TANPA RELOAD HALAMAN
            const saveStatusButton = detailContent.querySelector('#saveInternshipStatus');
            const detailStatusSelect = detailContent.querySelector('#detailInternshipStatus');

            saveStatusButton?.addEventListener('click', async () => {
                const newStatus = detailStatusSelect?.value;

                if (!newStatus) return;

                if (newStatus === currentStatus) {
                    showHrdToast('Status peserta belum berubah.', 'error');
                    return;
                }

                if (!confirm('Apakah Anda yakin ingin mengubah status pendaftar ini?')) {
                    return;
                }

                saveStatusButton.disabled = true;
                saveStatusButton.textContent = 'Menyimpan...';

                try {
                    const response = await fetch(
                        `${applicantBaseUrl}/${encodeURIComponent(id)}/status`,
                        {
                            method: 'PATCH',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                status: newStatus
                            })
                        }
                    );

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.message || 'Gagal memperbarui status peserta.'
                        );
                    }

                    // Perbarui status lokal
                    currentStatus = newStatus;

                    // Perbarui tulisan status pada modal
                    const statusDisplay = detailContent.querySelector(
                        '#currentInternshipStatus'
                    );

                    if (statusDisplay) {
                        statusDisplay.textContent =
                            statusLabels[newStatus] || newStatus;
                    }

                    // Perbarui status penerimaan peserta
                    isAccepted = newStatus === 'lolos';

                    // Perbarui tombol LoA sesuai status
                    const loaButton = detailContent.querySelector('#publishLoaButton');

                    if (loaButton) {
                        loaButton.disabled = loaIssued || !isAccepted;

                        loaButton.textContent = loaIssued
                            ? 'LoA Sudah Diterbitkan'
                            : 'Terbitkan LoA';

                        loaButton.className =
                            'inline-flex w-fit self-start min-h-10 items-center justify-center gap-2 rounded-lg px-5 py-2 text-xs font-bold transition ' +
                            (!loaIssued && isAccepted
                                ? 'bg-[#102b50] text-white hover:bg-[#183c68]'
                                : 'cursor-not-allowed bg-gray-200 text-gray-500');
                    }

                    // Perbarui keterangan LoA
                    const loaDescription = detailContent.querySelector('#loaDescription');

                    if (loaDescription) {
                        loaDescription.textContent = isAccepted
                            ? 'Peserta telah diterima. LoA siap diterbitkan.'
                            : 'LoA dapat diterbitkan setelah peserta dinyatakan diterima.';
                    }

                    // HITUNG ULANG KELAYAKAN PENERBITAN SERTIFIKAT
                    canIssueCertificate =
                        isAccepted &&
                        internshipEndDate !== null &&
                        daysUntilEnd <= 7;

                    // Ambil elemen tombol dan keterangan sertifikat
                    const certificateButton = detailContent.querySelector(
                        '#publishCertificateButton'
                    );

                    const certificateDescription = detailContent.querySelector(
                        '#certificateDescription'
                    );

                    // Perbarui tombol sertifikat
                    if (certificateButton) {
                        certificateButton.disabled =
                            certificateIssued || !canIssueCertificate;

                        certificateButton.className =
                            'inline-flex min-h-10 items-center justify-center rounded-lg px-4 py-2 text-xs font-bold transition ' +
                            (!certificateIssued && canIssueCertificate
                                ? 'bg-[#f7941d] text-white hover:bg-[#e7830b]'
                                : 'cursor-not-allowed bg-gray-200 text-gray-400');

                        certificateButton.textContent =
                            certificateIssued
                                ? 'Sertifikat Sudah Diterbitkan'
                                : canIssueCertificate
                                    ? 'Terbitkan Sertifikat'
                                    : 'Belum Waktunya Terbit';
                    }

                    // Perbarui keterangan sertifikat
                    if (certificateDescription) {
                        certificateDescription.textContent =
                            certificateIssued
                                ? 'Sertifikat sudah diterbitkan.'
                                : !isAccepted
                                    ? 'Sertifikat hanya tersedia untuk peserta yang diterima.'
                                    : !internshipEndDate
                                        ? 'Tanggal selesai magang belum tersedia.'
                                        : canIssueCertificate
                                            ? 'Sertifikat sudah dapat diterbitkan.'
                                            : 'Sertifikat dapat diterbitkan mulai H-7.';
                    }

                    // Tampilkan pop-up berhasil
                    showHrdToast('Status peserta berhasil diperbarui.');

                } catch (error) {
                    showHrdToast(
                        error.message || 'Terjadi kesalahan saat mengubah status.',
                        'error'
                    );

                    saveStatusButton.disabled = false;
                    saveStatusButton.textContent = 'Simpan Status';
                }
            });

           // TERBITKAN DAN UNDUH LoA
            const loaButton = detailContent.querySelector('#publishLoaButton');

            if (loaIssued && loaButton) {
                loaButton.disabled = true;
                loaButton.textContent = 'LoA Sudah Diterbitkan';
                loaButton.className =
                    'inline-flex min-h-10 items-center justify-center gap-2 rounded-lg px-4 py-2 text-xs font-bold transition cursor-not-allowed bg-gray-200 text-gray-500';
            }

            loaButton?.addEventListener('click', async () => {
                if (currentStatus !== 'lolos') {
                    showHrdToast('LoA hanya dapat diterbitkan untuk peserta yang diterima.', 'error');
                    return;
                }

                if (!confirm('Apakah Anda yakin ingin menerbitkan LoA untuk peserta ini?')) {
                    return;
                }

                loaButton.disabled = true;
                loaButton.textContent = 'Menerbitkan...';

                try {
                    const response = await fetch(
                        `${applicantBaseUrl}/${encodeURIComponent(id)}/loa/publish`,
                        {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }
                    );

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Gagal menerbitkan LoA.');
                    }

                    loaIssued = true;
                    loaButton.disabled = true;
                    loaButton.textContent = 'LoA Sudah Diterbitkan';

                    loaButton.className =
                        'inline-flex w-fit self-start min-h-10 items-center justify-center gap-2 rounded-lg px-5 py-2 text-xs font-bold transition cursor-not-allowed bg-gray-200 text-gray-500';

                    showHrdToast('LoA berhasil diterbitkan dan disimpan.');

                } catch (error) {
                    loaButton.disabled = false;
                    loaButton.textContent = 'Terbitkan LoA';

                    showHrdToast(
                        error.message || 'Terjadi kesalahan saat menerbitkan LoA.',
                        'error'
                    );
                }
            });

            // TERBITKAN SERTIFIKAT MAGANG
            const certificateButton = detailContent.querySelector(
                '#publishCertificateButton'
            );

            const certificateDescription = detailContent.querySelector(
                '#certificateDescription'
            );

            certificateButton?.addEventListener('click', async () => {

                if (currentStatus !== 'lolos') {
                    showHrdToast(
                        'Sertifikat hanya dapat diterbitkan untuk peserta yang diterima.',
                        'error'
                    );
                    return;
                }

                if (!canIssueCertificate) {
                    showHrdToast(
                        'Sertifikat baru dapat diterbitkan mulai H-7 sebelum magang berakhir.',
                        'error'
                    );
                    return;
                }

                if (certificateIssued) {
                    showHrdToast(
                        'Sertifikat peserta sudah diterbitkan.',
                        'error'
                    );
                    return;
                }

                if (!confirm(
                    'Apakah Anda yakin ingin menerbitkan sertifikat magang untuk peserta ini?'
                )) {
                    return;
                }

                certificateButton.disabled = true;
                certificateButton.textContent = 'Menerbitkan...';

                try {
                    const response = await fetch(
                        `${applicantBaseUrl}/${encodeURIComponent(id)}/certificate/publish`,
                        {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).content,
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }
                    );

                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(
                            result.message || 'Gagal menerbitkan sertifikat.'
                        );
                    }

                    // Perbarui status sertifikat
                    certificateIssued = true;

                    certificateButton.disabled = true;
                    certificateButton.textContent = 'Sertifikat Sudah Diterbitkan';

                    certificateButton.className =
                        'inline-flex min-h-10 items-center justify-center rounded-lg px-4 py-2 text-xs font-bold transition cursor-not-allowed bg-gray-200 text-gray-500';

                    if (certificateDescription) {
                        certificateDescription.textContent =
                            'Sertifikat berhasil diterbitkan dan disimpan.';
                    }

                    // Tampilkan pop-up berhasil
                    showHrdToast(
                        'Sertifikat magang berhasil diterbitkan dan disimpan.'
                    );

                } catch (error) {

                    certificateButton.disabled = false;
                    certificateButton.textContent = 'Terbitkan Sertifikat';

                    showHrdToast(
                        error.message || 'Terjadi kesalahan saat menerbitkan sertifikat.',
                        'error'
                    );
                }
            });

            // Tombol preview dokumen wajib
            detailContent.querySelectorAll('.preview-document-btn').forEach(button => {
                button.addEventListener('click', () => {
                    const key = button.dataset.documentKey;
                    const label = button.dataset.documentLabel;
                    const filePath = button.dataset.documentPath;

                    const url =
                        `${applicantBaseUrl}/${encodeURIComponent(id)}` +
                        `/documents/${encodeURIComponent(key)}`;

                    window.previewInternshipDocument(url, label);
                });
            });

            // Tombol preview dokumen pendukung
            detailContent.querySelectorAll('.preview-supporting-btn').forEach(button => {
            button.addEventListener('click', () => {
                const index = Number(button.dataset.supportingIndex);
                const label = button.dataset.documentLabel;

                const filePath = supportingDocuments[index];

                const url =
                    `${applicantBaseUrl}/${encodeURIComponent(id)}` +
                    `/documents/supporting-${index}`;

                window.previewInternshipDocument(url, label);
            });
        });

        } catch (error) {
            detailContent.className = 'rounded-lg bg-red-50 p-5 text-sm text-red-700';
            detailContent.textContent = error.message || 'Terjadi kesalahan saat memuat detail peserta.';
        }
    };
    
    // PREVIEW DOKUMEN
    const documentImage = element('internshipDocumentImage');
    const documentPanel = element('internshipDocumentPanel');
    const documentArea = element('internshipDocumentArea');

    let activeDocumentObjectUrl = null;


    window.previewInternshipDocument = async function (url, label) {

        if (!documentModal || !documentFrame || !documentImage) {
            alert('Modal preview dokumen tidak ditemukan.');
            return;
        }

        documentTitle.textContent = label || 'Preview Dokumen';

        // Nonaktifkan event gambar sebelumnya sebelum mengosongkan src
        documentImage.onload = null;
        documentImage.onerror = null;

        documentImage.classList.add('hidden');
        documentFrame.classList.add('hidden');

        documentImage.removeAttribute('src');
        documentFrame.src = 'about:blank';

        if (activeDocumentObjectUrl) {
            URL.revokeObjectURL(activeDocumentObjectUrl);
            activeDocumentObjectUrl = null;
        }

        documentModal.classList.remove('hidden');
        documentModal.classList.add('flex');

        document.body.style.overflow = 'hidden';

        try {

            const response = await fetch(url, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/pdf, image/jpeg, image/png',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`Dokumen gagal dimuat. HTTP ${response.status}`);
            }

            const blob = await response.blob();
            const mimeType = blob.type.toLowerCase();

            if (
                !mimeType.startsWith('image/') &&
                mimeType !== 'application/pdf'
            ) {
                throw new Error('Format dokumen tidak didukung: ' + mimeType);
            }

            activeDocumentObjectUrl = URL.createObjectURL(blob);

            if (mimeType.startsWith('image/')) {

                documentPanel.style.width = 'fit-content';
                documentPanel.style.height = 'auto';

                documentArea.style.width = 'fit-content';
                documentArea.style.height = 'auto';
                documentArea.style.flex = '';

                documentImage.onload = function () {
                    documentImage.classList.remove('hidden');
                };

                documentImage.onerror = function () {
                    console.error('Gagal membaca gambar:', url);
                    documentImage.classList.add('hidden');

                    // Tidak menampilkan alert ketika gambar sedang dibersihkan
                };

                documentImage.src = activeDocumentObjectUrl;

            } else {

                documentPanel.style.width = '94vw';
                documentPanel.style.height = '92vh';

                documentArea.style.width = '100%';
                documentArea.style.height = '100%';
                documentArea.style.flex = '1';

                documentFrame.style.width = '100%';
                documentFrame.style.height = '100%';

                documentFrame.classList.remove('hidden');

                documentFrame.src =
                    activeDocumentObjectUrl + '#page=1&zoom=page-fit';
            }

        } catch (error) {

            console.error('Preview dokumen:', error);

            alert(error.message || 'Dokumen tidak dapat ditampilkan.');

            window.closeInternshipDocument();
        }
    };

    // TUTUP PREVIEW DOKUMEN 
    window.closeInternshipDocument = function () {

        if (!documentModal) return;

        documentModal.classList.add('hidden');
        documentModal.classList.remove('flex');

        // Hapus event sebelum membersihkan gambar
        documentImage.onload = null;
        documentImage.onerror = null;

        documentImage.removeAttribute('src');
        documentImage.classList.add('hidden');

        documentFrame.src = 'about:blank';
        documentFrame.classList.add('hidden');

        if (activeDocumentObjectUrl) {
            URL.revokeObjectURL(activeDocumentObjectUrl);
            activeDocumentObjectUrl = null;
        }

        documentPanel.style.width = 'fit-content';
        documentPanel.style.height = 'auto';

        documentArea.style.width = 'fit-content';
        documentArea.style.height = 'auto';
        documentArea.style.flex = '';

        documentFrame.style.width = '92vw';
        documentFrame.style.height = '82vh';

        document.body.style.overflow =
            detailModal && !detailModal.classList.contains('hidden')
                ? 'hidden'
                : '';
    };

    // TUTUP MODAL DETAIL
    window.closeInternshipDetail = function () {
        if (!detailModal) return;

        detailModal.classList.add('hidden');

        document.body.style.overflow = '';
    };

    // Klik area luar modal detail
    detailModal?.addEventListener('click', event => {
        if (event.target === detailModal) {
            window.closeInternshipDetail();
        }
    });

    // Klik area luar modal preview
    documentModal?.addEventListener('click', event => {
        if (event.target === documentModal) {
            window.closeInternshipDocument();
        }
    });

    // Tombol Escape
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            if (documentModal && !documentModal.classList.contains('hidden')) {
                window.closeInternshipDocument();
            } else {
                if (!desktopQuery.matches) closeSidebar();
                window.closeInternshipDetail();
            }
        }
    });

    // PENCARIAN OTOMATIS
    const filterForm = element('internshipFilterForm');
    const searchInput = element('internshipSearch');
    const statusSelect = element('internshipStatus');

    let searchTimer = null;

    // Cari otomatis setelah berhenti mengetik 500 ms
    searchInput?.addEventListener('input', function () {
        clearTimeout(searchTimer);

        searchTimer = setTimeout(() => {
            filterForm?.requestSubmit();
        }, 500);
    });

    // Filter status langsung diterapkan
    statusSelect?.addEventListener('change', function () {
        clearTimeout(searchTimer);
        filterForm?.requestSubmit();
    });

    if (!desktopQuery.matches) closeSidebar();

})();
</script>

</body>
</html>
