
@php
    $user = auth()->user();
    $displayName = $user->name ?? 'HRD';
    $avatar = strtoupper(substr($displayName, 0, 1));

    $menus = [
        'MENU UTAMA' => [

            [
                'Dashboard',
                'hrd.dashboard',
                'hrd.dashboard',
                '<rect x="3" y="3" width="8" height="8" rx="1.5"/><rect x="13" y="3" width="8" height="5" rx="1.5"/><rect x="13" y="10" width="8" height="11" rx="1.5"/><rect x="3" y="13" width="8" height="8" rx="1.5"/>'
            ],

        ],

        'MANAJEMEN PROGRAM' => [

            [
                'Program Magang',
                'hrd.programs.internship.index',
                'hrd.programs.internship.*',
                '<path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H20v17H6.5A2.5 2.5 0 0 1 4 17.5z"/><path d="M4 17.5A2.5 2.5 0 0 1 6.5 15H20M8 7h8M8 10h8"/>'
            ],

            [
                'Lowongan Pekerjaan',
                'hrd.programs.vacancies.index',
                'hrd.programs.vacancies.*',
                '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M8 4V2m8 2V2M3 9h18M7 13h4m-4 3h7"/>'
            ],

        ],

        'DATA PENDAFTARAN' => [

            [
                'Pendaftar Magang',
                'hrd.applicants.internship.index',
                'hrd.applicants.internship.*',
                '<circle cx="9" cy="7" r="3"/><path d="M3.5 20v-1.5A5.5 5.5 0 0 1 9 13h1a5.5 5.5 0 0 1 5.5 5.5V20z"/><path d="M16 4.5a3 3 0 0 1 0 5.8M17 13a5 5 0 0 1 3.5 4.8V20"/>'
            ],

            [
                'Pelamar Kerja',
                'hrd.applicants.staff.index',
                'hrd.applicants.staff.*',
                '<circle cx="9" cy="7" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1z"/><path d="m16 11 2 2 4-4"/>'
            ],

        ],

        'PROSES SELEKSI' => [

            [
                'Jadwal Seleksi',
                'hrd.selection.schedule',
                'hrd.selection.schedule',
                '<rect x="3" y="4" width="18" height="17" rx="2"/><path d="M16 2v4M8 2v4M3 9h18M8 13h3m-3 4h7"/>'
            ],

        ],

        'PELAPORAN' => [

            [
                'Laporan Data Pelamar',
                'hrd.reports.index',
                'hrd.reports.*',
                '<path d="M4 19V5m0 14h17"/><rect x="7" y="11" width="3" height="5" rx=".5"/><rect x="13" y="7" width="3" height="9" rx=".5"/><rect x="19" y="3" width="2" height="13" rx=".5"/>'
            ],

        ],

    ];
@endphp

{{-- SIDEBAR --}}
<aside
    id="hrdSidebar"
    class="sidebar fixed inset-y-0 left-0 z-[100] flex h-screen w-[280px] max-w-[88vw] flex-col bg-[#0b203c] text-[#dce6f4] shadow-xl transition-transform duration-300 ease-in-out"
>

    {{-- BRAND --}}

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

    {{-- NAVIGASI --}}

        <nav
            class="sidebar-content min-h-0 flex-1 overflow-y-auto px-[18px] py-3"
            aria-label="Navigasi HRD"
        >

            @foreach($menus as $heading => $items)

                <div class="px-[11px] pb-[9px] pt-[17px] text-[9px] font-extrabold tracking-[1px] text-[#8296b2]">

                    {{ $heading }}

                </div>

                @foreach($items as [$label, $routeName, $pattern, $icon])

                    <a
                        href="{{ route($routeName) }}"

                        class="nav-link mb-[5px] flex min-h-[43px] items-center gap-[11px] rounded-lg px-3 py-[10px] text-[11px] transition-all duration-200 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400 {{ request()->routeIs($pattern) ? 'bg-[#f7941d] text-white font-extrabold shadow-[0_5px_15px_rgba(247,148,29,0.2)]' : 'text-[#c2d0e2]' }}"

                        @if(request()->routeIs($pattern))
                            aria-current="page"
                        @endif
                    >

                        <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center">

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="h-5 w-5"
                                aria-hidden="true"
                            >

                                {!! $icon !!}

                            </svg>

                        </span>

                        <span>
                            {{ $label }}
                        </span>

                    </a>

                @endforeach

            @endforeach

        </nav>

    {{-- PROFIL DAN LOGOUT --}}

        <div class="shrink-0 border-t border-[#e8edf4] bg-white p-[15px]">

            <details class="sidebar-profile-dropdown relative w-full">

                <summary class="sidebar-profile-trigger flex w-full cursor-pointer list-none items-center gap-[9px]">

                    <div class="grid h-[35px] w-[35px] shrink-0 place-items-center rounded-full bg-[#f7941d] font-extrabold text-white">

                        {{ $avatar }}

                    </div>

                    <div class="min-w-0 flex-1">

                        <div class="profile-name overflow-hidden text-ellipsis whitespace-nowrap text-[11px] font-bold text-[#102b50]">

                            {{ $displayName }}

                        </div>

                        <div class="profile-role mt-1 text-[9px] text-[#8793a5]">

                            Human Resource Department

                        </div>

                    </div>

                    <span class="sidebar-profile-chevron ml-auto flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-orange-50 text-orange-600 transition-colors duration-200">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            class="h-5 w-5"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >

                            <path d="m6 9 6 6 6-6"/>

                        </svg>

                    </span>

                </summary>


                <div class="absolute bottom-[calc(100%+10px)] left-0 right-0 z-[110] rounded-xl border border-slate-200 bg-white p-3 shadow-[0_12px_30px_rgba(15,23,42,0.16)]">

                    <form
                        action="{{ route('logout') }}"
                        method="POST"
                        class="m-0"
                    >

                        @csrf

                        <button
                            type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-lg border-0 bg-[#fff1f0] p-[10px] text-[11px] font-bold text-[#c0392b] transition-colors hover:bg-red-100"
                        >

                            <svg
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >

                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>

                                <path d="M16 17l5-5-5-5"/>

                                <path d="M21 12H9"/>

                            </svg>

                            <span>Keluar</span>

                        </button>

                    </form>

                </div>

            </details>

        </div>

</aside>
