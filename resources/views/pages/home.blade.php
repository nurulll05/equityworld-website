@extends('layouts.app')

@section('title', 'Beranda | PT Equityworld Futures')

@section('meta_description', 'Informasi profil, legalitas, peluang karier, dan berita PT Equityworld Futures.')

@section('content')

<div class="ewf-home">

@php
    // GAMBAR HERO

    $heroImage = data_get($cmsContent ?? [], 'home.hero.image', []);

    $heroImageSrc = $heroImage['src'] ?? asset('images/gedung.jpeg');

    $heroImageAlt = $heroImage['alt'] ?? 'Gedung PT Equityworld Futures';
@endphp


{{-- =====================================================
     HERO SECTION
====================================================== --}}

<section class="relative isolate flex min-h-[540px] items-center overflow-hidden bg-[#08132d] py-10 lg:min-h-[560px] lg:py-12">

    {{-- BACKGROUND GEDUNG SISI KANAN --}}

    <img
        src="{{ $heroImageSrc }}"
        alt="{{ $heroImageAlt }}"
        aria-hidden="true"
        class="pointer-events-none absolute right-0 top-0 -z-20 h-full w-full object-cover object-right opacity-80 lg:w-[75%]"
        data-cms-editable="home.hero.image"
        data-cms-type="image"
    >

    {{-- GRADIENT MENYATUKAN GEDUNG DENGAN NAVY --}}

    <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-r from-[#08132d] from-10% via-[#08132d]/75 via-45% to-[#08132d]/10"></div>

    {{-- GRADIENT BAWAH --}}

    <div class="pointer-events-none absolute inset-0 -z-10 bg-gradient-to-t from-[#08132d]/90 via-transparent to-[#08132d]/20"></div>

    {{-- AKSEN CAHAYA --}}

    <div class="pointer-events-none absolute -right-32 bottom-0 -z-10 h-80 w-80 rounded-full bg-orange-500/10 blur-[100px]"></div>


    <div class="mx-auto grid w-full max-w-[1540px] grid-cols-1 items-center gap-9 px-6 md:grid-cols-[minmax(0,1.15fr)_minmax(360px,0.85fr)] md:gap-8 md:px-10 lg:gap-10 lg:px-14">

        {{-- KONTEN KIRI --}}

        <div class="relative z-10 text-white">

            {{-- STATUS KONEKSI --}}

            <span class="mb-6 inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/[0.08] px-4 py-2.5 text-[10px] font-semibold tracking-wider text-blue-100 sm:text-[11px]">

                <span
                    id="connection-indicator"
                    class="h-2 w-2 shrink-0 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_12px_rgba(52,211,153,0.8)]"
                    aria-label="Status koneksi"
                    title="Memeriksa koneksi"
                ></span>

                PERUSAHAAN PERDAGANGAN BERJANGKA TERPERCAYA

            </span>


            {{-- JUDUL --}}

            @php

                $heroCms = data_get(
                    $cmsContent ?? [],
                    'home.hero',
                    []
                );

                $heroSegments = $heroCms['segments'] ?? [

                    [
                        'text' => 'Membangun Masa',
                        'color' => '#FFFFFF',
                        'line_break_after' => true,
                    ],

                    [
                        'text' => 'Depan Finansial',
                        'color' => '#FFFFFF',
                        'line_break_after' => true,
                    ],

                    [
                        'text' => 'Bersama',
                        'color' => '#FFFFFF',
                        'line_break_after' => false,
                    ],

                    [
                        'text' => 'Equityworld',
                        'color' => '#F97316',
                        'line_break_after' => false,
                    ],

                ];

                $heroFont = $heroCms['font'] ?? 'Manrope';

                $heroSize = $heroCms['size'] ?? 54;

                $heroWeight = $heroCms['weight'] ?? 800;


                // DESKRIPSI HERO

                $heroDescription = data_get(
                    $cmsContent ?? [],
                    'home.hero.description',
                    []
                );

                $descriptionText = $heroDescription['content']
                    ?? 'Penyedia layanan transaksi perdagangan berjangka profesional dan transparan di Indonesia. Didukung oleh regulasi resmi dan tenaga ahli berpengalaman.';

                $descriptionColor = $heroDescription['color'] ?? '#DBEAFE';

                $descriptionFont = $heroDescription['font'] ?? 'DM Sans';

                $descriptionSize = $heroDescription['size'] ?? 15;

                $descriptionWeight = $heroDescription['weight'] ?? 400;

                $descriptionAlign = $heroDescription['align'] ?? 'left';


                // TOMBOL HERO

                $heroButton = data_get(
                    $cmsContent ?? [],
                    'home.hero.button',
                    []
                );

                $heroButtonLabel = $heroButton['label'] ?? 'Tentang Perusahaan';

                $heroButtonUrl = $heroButton['url'] ?? route('about');

                $heroButtonBackground = $heroButton['background_color'] ?? '#2563EB';

                $heroButtonTextColor = $heroButton['text_color'] ?? '#FFFFFF';


                // TOMBOL KARIER DAN MAGANG

                $careerButton = data_get(
                    $cmsContent ?? [],
                    'home.hero.career_button',
                    []
                );

                $careerButtonLabel = $careerButton['label'] ?? 'Gabung Karier & Magang';

                $careerButtonUrl = $careerButton['url'] ?? route('careers');

                $careerButtonBackground = $careerButton['background_color'] ?? '#F97316';

                $careerButtonTextColor = $careerButton['text_color'] ?? '#FFFFFF';

            @endphp


            <h1
                class="max-w-3xl leading-[1.1] tracking-tight text-4xl sm:text-5xl lg:text-[48px] xl:text-[54px]"
                style="
                    font-family: '{{ $heroFont }}', sans-serif;
                    font-size: {{ (int) $heroSize }}px;
                    font-weight: {{ (int) $heroWeight }};
                "

                @if($isVisualEditor ?? false)
                    data-cms-editable="home.hero.title"
                    data-cms-label="Judul Utama"
                @endif
            >

                @foreach($heroSegments as $segment)

                    <span style="color: {{ $segment['color'] ?? '#FFFFFF' }}">

                        {{ $segment['text'] ?? '' }}

                    </span>

                    @if(!empty($segment['line_break_after']))

                        <br>

                    @endif

                @endforeach

            </h1>


            {{-- DESKRIPSI --}}

            <p
                class="mt-5 max-w-xl text-sm leading-7 sm:text-[15px]"
                style="
                    color: {{ $descriptionColor }};
                    font-family: '{{ $descriptionFont }}', sans-serif;
                    font-size: {{ (int) $descriptionSize }}px;
                    font-weight: {{ (int) $descriptionWeight }};
                    text-align: {{ $descriptionAlign }};
                "
                data-cms-editable="home.hero.description"
                data-cms-type="text"
                data-cms-label="Deskripsi Hero"
            >

                {{ $descriptionText }}

            </p>


            {{-- TOMBOL --}}

            <div class="mt-6 flex items-center gap-3">

                <a
                    href="{{ $heroButtonUrl }}"
                    class="inline-flex items-center gap-3 whitespace-nowrap rounded-lg px-5 py-3 text-xs font-bold shadow-lg transition duration-300 hover:-translate-y-1 sm:px-6 sm:py-3.5 sm:text-sm"
                    style="
                        background-color: {{ $heroButtonBackground }};
                        color: {{ $heroButtonTextColor }};
                    "
                    data-cms-editable="home.hero.button"
                    data-cms-type="button"
                    data-cms-label="Tombol Tentang Perusahaan"
                >

                    {{ $heroButtonLabel }}

                    <span aria-hidden="true">→</span>

                </a>


                <a
                    href="{{ route('careers') }}"
                    class="inline-flex items-center gap-3 rounded-lg bg-orange-500 px-5 py-3 text-xs font-bold text-white shadow-lg shadow-orange-500/20 transition duration-300 hover:-translate-y-1 hover:bg-orange-400 sm:px-6 sm:py-3.5 sm:text-sm"
                    data-cms-editable="home.hero.career_button"
                    data-cms-type="button"
                    data-cms-label="Tombol Gabung Karier & Magang"
                >

                    <svg
                        class="h-4 w-4 shrink-0"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <rect x="3" y="7" width="18" height="14" rx="2"/>

                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>

                        <path d="M3 12h18"/>

                        <path d="M10 12v2h4v-2"/>

                    </svg>

                    Gabung Karier &amp; Magang

                </a>

            </div>


            {{-- STATISTIK --}}

            <div class="mt-7 grid max-w-xl grid-cols-3 gap-4 border-t border-white/15 pt-5 sm:gap-6">

                <div>

                    <strong class="block text-2xl font-extrabold text-white">
                        100%
                    </strong>

                    <span class="mt-1 block text-[10px] leading-5 text-blue-200 sm:text-xs">
                        Terdaftar BAPPEBTI*
                    </span>

                </div>


                <div>

                    <strong class="block text-2xl font-extrabold text-white">
                        10+
                    </strong>

                    <span class="mt-1 block text-[10px] leading-5 text-blue-200 sm:text-xs">
                        Tahun Pengalaman*
                    </span>

                </div>


                <div>

                    <strong class="block text-2xl font-extrabold text-white">
                        100%
                    </strong>

                    <span class="mt-1 block text-[10px] leading-5 text-blue-200 sm:text-xs">
                        Harga Live*
                    </span>

                </div>

            </div>

        </div>

    </div>

</section>


{{-- =====================================================
     PROFIL PERUSAHAAN
====================================================== --}}

<section class="bg-[#f7f9fc] px-6 pt-6 pb-8 sm:px-8 lg:px-10 lg:pt-8 lg:pb-10">

    <div class="mx-auto max-w-[1200px]">

        {{-- JUDUL SECTION --}}

        <div class="mb-9 text-center">

            <span class="text-[10px] font-extrabold tracking-[0.12em] text-orange-500">

                PROFIL PERUSAHAAN

            </span>

            <h2 class="mt-2 font-['Manrope'] text-2xl font-extrabold tracking-tight text-[#172033] sm:text-3xl">

                Mengenal PT Equityworld Futures

            </h2>

            <div class="mx-auto mt-3 h-[3px] w-11 rounded-full bg-orange-500"></div>

            <p class="mx-auto mt-3 max-w-2xl text-xs leading-6 text-slate-500 sm:text-sm">

                PT Equityworld Futures adalah anggota Bursa Berjangka
                yang diawasi langsung oleh BAPPEBTI.

            </p>

        </div>


        {{-- GRID KARTU --}}

        <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-2">

            {{-- KARTU VISI DAN MISI --}}

            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_8px_25px_rgba(15,23,42,0.07)] ring-1 ring-slate-900/[0.02] transition duration-300 hover:-translate-y-1 hover:shadow-[0_14px_32px_rgba(15,23,42,0.10)] sm:p-7">

                <div class="mb-5 flex items-center gap-3">

                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                        <svg
                            class="h-6 w-6"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >

                            <circle cx="12" cy="12" r="9"/>

                            <circle cx="12" cy="12" r="5"/>

                            <circle cx="12" cy="12" r="1.5"/>

                            <path d="m14 10 7-7"/>

                            <path d="M16 3h5v5"/>

                        </svg>

                    </span>

                    <h3 class="font-['Manrope'] text-sm font-extrabold text-[#172033]">

                        Visi &amp; Misi

                    </h3>

                </div>


                {{-- VISI --}}

                <div class="mb-5">

                    <h4 class="mb-2 text-[11px] font-bold text-[#172033]">

                        Visi:

                    </h4>

                    <p class="text-[11px] leading-[1.8] text-slate-500 sm:text-xs">

                        Menjadi perusahaan pialang berjangka yang unggul
                        dan terpercaya, dengan standar operasional yang
                        modern, transparan, serta memberikan nilai
                        strategis bagi perkembangan industri dan
                        perekonomian nasional.

                    </p>

                </div>


                {{-- MISI --}}

                <div>

                    <h4 class="mb-2 text-[11px] font-bold text-[#172033]">

                        Misi:

                    </h4>

                    <ul class="list-disc space-y-1 pl-4 text-[11px] leading-[1.65] text-slate-500 sm:text-xs">

                        <li>

                            Menyediakan layanan perdagangan berjangka
                            yang profesional, aman, dan berintegritas tinggi.

                        </li>

                        <li>

                            Mengembangkan kualitas sumber daya manusia
                            untuk menghadirkan layanan yang kompeten
                            dan berdaya saing.

                        </li>

                        <li>

                            Mengimplementasikan tata kelola perusahaan
                            yang transparan dan akuntabel.

                        </li>

                        <li>

                            Memperluas akses edukasi serta literasi
                            perdagangan berjangka kepada masyarakat.

                        </li>

                    </ul>

                </div>

            </article>


            {{-- KARTU MENGAPA MEMILIH EQUITYWORLD --}}

            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_8px_25px_rgba(15,23,42,0.07)] ring-1 ring-slate-900/[0.02] transition duration-300 hover:-translate-y-1 hover:shadow-[0_14px_32px_rgba(15,23,42,0.10)] sm:p-7">

                <h3 class="mb-6 font-['Manrope'] text-sm font-extrabold text-[#172033]">

                    Mengapa Harus Bergabung dengan PT Equityworld Futures?

                </h3>

                <div class="space-y-5">

                    {{-- KEUNGGULAN 1 --}}

                    <div class="flex items-start gap-3">

                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-orange-100 text-orange-500">

                            <svg
                                class="h-6 w-6"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >

                                <rect x="3" y="7" width="18" height="14" rx="2"/>

                                <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>

                                <path d="M3 12h18"/>

                                <path d="m14 16 2-2 2 2"/>

                                <path d="M16 14v4"/>

                            </svg>

                        </span>

                        <div class="min-w-0 pt-0.5">

                            <h4 class="text-[11px] font-bold text-[#172033]">

                                Kesempatan Mengembangkan Karier

                            </h4>

                            <p class="mt-1 text-[10px] leading-[1.7] text-slate-500 sm:text-[11px]">

                                Bangun pengalaman profesional dan kembangkan potensi diri melalui berbagai kesempatan untuk bertumbuh bersama perusahaan.

                            </p>

                        </div>

                    </div>


                    {{-- KEUNGGULAN 2 --}}

                    <div class="flex items-start gap-3">

                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-blue-500">

                            <svg
                                class="h-6 w-6"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >

                                <path d="m2 10 10-5 10 5-10 5-10-5Z"/>

                                <path d="M6 12v5c3.5 3 8.5 3 12 0v-5"/>

                                <path d="M22 10v6"/>

                            </svg>

                        </span>

                        <div class="min-w-0 pt-0.5">

                            <h4 class="text-[11px] font-bold text-[#172033]">

                                Pengembangan Kompetensi

                            </h4>

                            <p class="mt-1 text-[10px] leading-[1.7] text-slate-500 sm:text-[11px]">

                                Tingkatkan kemampuan, pengetahuan, dan keterampilan sebagai bekal menghadapi tantangan dunia kerja.

                            </p>

                        </div>

                    </div>


                    {{-- KEUNGGULAN 3 --}}

                    <div class="flex items-start gap-3">

                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-500">

                            <svg
                                class="h-6 w-6"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >

                                <circle cx="12" cy="5" r="3"/>

                                <circle cx="5" cy="18" r="3"/>

                                <circle cx="19" cy="18" r="3"/>

                                <path d="m10.5 7.5-4 7.5"/>

                                <path d="m13.5 7.5 4 7.5"/>

                                <path d="M8 18h8"/>

                            </svg>

                        </span>

                        <div class="min-w-0 pt-0.5">

                            <h4 class="text-[11px] font-bold text-[#172033]">

                                Pengalaman dan Relasi Profesional

                            </h4>

                            <p class="mt-1 text-[10px] leading-[1.7] text-slate-500 sm:text-[11px]">

                                Perluas jaringan, belajar bekerja sama dalam tim, serta membangun pengalaman di lingkungan kerja profesional.

                            </p>

                        </div>

                    </div>

                </div>

            </article>

        </div>

    </div>

</section>


{{-- =====================================================
     GALERI MAGANG
====================================================== --}}

<section class="px-5 py-7 md:py-9" style="background-color: #f0f5fc;">

    <div class="mx-auto max-w-6xl">

        <div
            class="rounded-2xl border border-blue-200 px-6 py-6 text-center shadow-sm md:px-10 md:py-7"
            style="background-color: #dceafb !important;"
        >

            {{-- JUDUL --}}

            <span class="text-[9px] font-bold tracking-[0.15em] text-[#e87532]">

                GALERI MAGANG

            </span>


            <h2 class="mt-1 text-xl font-extrabold tracking-tight text-[#1c3e79] md:text-2xl">

                Ruang Belajar dan Berkembang

            </h2>


            {{-- GARIS ORANGE --}}

            <div class="mx-auto mt-2 h-[3px] w-10 rounded-full bg-orange-400"></div>


            {{-- LOGO --}}

            <div class="mx-auto mt-2 flex items-center justify-center">

                <img
                    src="{{ asset('images/GM.jpeg') }}"
                    alt="Logo Galeri Magang"
                    style="width: 55px; height: 55px; object-fit: contain;"
                    loading="lazy"
                >

            </div>


            {{-- PENJELASAN --}}

            <p class="mx-auto mt-2 max-w-3xl text-xs leading-relaxed text-[#405a7a] md:text-sm">

                Galeri Magang merupakan wadah bagi mahasiswa dan pelajar untuk memperoleh pengalaman serta mengenal dunia kerja secara langsung di PT Equityworld Futures.

                Melalui program ini, peserta dapat mengembangkan keterampilan, membangun kepercayaan diri, dan mempersiapkan diri menghadapi dunia profesional.

            </p>

        </div>

    </div>

</section>


{{-- =====================================================
     KARIER
====================================================== --}}

<section class="bg-[#f7f9fc] px-6 pt-10 pb-6 sm:px-8 lg:px-10 lg:pt-12 lg:pb-6">

    <div class="mx-auto max-w-[1400px]">

        {{-- JUDUL --}}

        <div class="text-center">

            <span class="text-[10px] font-extrabold tracking-[0.12em] text-orange-500">

                PELUANG KARIER &amp; PENGEMBANGAN

            </span>

            <h2 class="mt-2 font-['Manrope'] text-2xl font-extrabold tracking-tight text-[#172033] sm:text-3xl">

                Bergabung Bersama Tim Equityworld

            </h2>

            <div class="mx-auto mt-3 h-[3px] w-11 rounded-full bg-orange-500"></div>

            <p class="mx-auto mt-3 max-w-2xl text-xs leading-6 text-slate-500 sm:text-sm">

                Kembangkan potensi dan karier Anda di industri jasa keuangan
                profesional. Kami membuka kesempatan untuk Staff Profesional
                dan Program Magang Mahasiswa/Lulusan Baru.

            </p>

        </div>


        {{-- =====================================================
             TAB KATEGORI
        ====================================================== --}}

        <div class="mt-7 flex justify-center px-2">

            <div
                class="relative isolate grid w-full max-w-[560px] grid-cols-2 rounded-xl border border-slate-300 bg-white p-1.5 shadow-[0_2px_8px_rgba(15,23,42,0.08)]"
                role="tablist"
                aria-label="Kategori peluang karier"
            >

                {{-- INDIKATOR AKTIF --}}

                <span
                    id="career-tab-indicator"
                    class="pointer-events-none absolute left-1.5 top-1.5 bottom-1.5 z-0 w-[calc(50%-0.375rem)] rounded-lg bg-[#101a30] shadow-md transition-transform duration-300 ease-in-out"
                ></span>


                {{-- STAFF --}}

                <button
                    type="button"
                    role="tab"
                    id="tab-staff"
                    data-career-tab="staff"
                    aria-selected="true"
                    aria-controls="career-staff-panel"
                    class="relative z-10 flex min-h-[44px] appearance-none items-center justify-center gap-2 rounded-lg border-0 bg-transparent px-2 py-2 text-center text-xs font-bold text-white outline-none sm:text-sm"
                >

                    <svg
                        class="h-4 w-4 shrink-0"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <rect x="3" y="7" width="18" height="14" rx="2"/>

                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>

                        <path d="M3 12h18"/>

                    </svg>

                    Staff Kantor (Full-Time)

                </button>


                {{-- MAGANG --}}

                <button
                    type="button"
                    role="tab"
                    id="tab-internship"
                    data-career-tab="internship"
                    aria-selected="false"
                    aria-controls="career-internship-panel"
                    class="relative z-10 flex min-h-[44px] appearance-none items-center justify-center gap-2 rounded-lg border-0 bg-transparent px-2 py-2 text-center text-xs font-semibold text-slate-600 outline-none sm:text-sm"
                >

                    <svg
                        class="h-4 w-4 shrink-0"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >

                        <path d="m2 10 10-5 10 5-10 5-10-5Z"/>

                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>

                        <path d="M22 10v6"/>

                    </svg>

                    Program Magang

                </button>

            </div>

        </div>


        {{-- =====================================================
             PANEL STAFF
        ====================================================== --}}

        <div
            id="career-staff-panel"
            class="mt-8"
            role="tabpanel"
            aria-labelledby="tab-staff"
        >

            {{-- CEK KETERSEDIAAN LOWONGAN AKTIF --}}

            @if(collect($staffPositions ?? [])->isNotEmpty())

                {{-- AREA SLIDER --}}

                <div
                    id="homeStaffSlider"
                    class="flex items-center gap-2 sm:gap-3"
                >

                    {{-- TOMBOL SEBELUMNYA --}}

                    <button
                        id="homeStaffPrev"
                        type="button"
                        class="appearance-none border-0 bg-transparent p-0 outline-none flex h-10 w-10 shrink-0 items-center justify-center text-[#101a30] transition hover:text-orange-500 disabled:cursor-not-allowed disabled:opacity-25"
                        aria-label="Posisi sebelumnya"
                    >

                        <svg
                            class="h-7 w-7"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >

                            <path d="m15 18-6-6 6-6"/>

                        </svg>

                    </button>


                    {{-- AREA KARTU --}}

                    <div class="min-w-0 flex-1 overflow-hidden">

                        <div
                            id="homeStaffTrack"
                            class="relative flex transition-transform duration-500 ease-in-out"
                        >

                            @foreach($staffPositions as $position)

                                <div
                                    class="shrink-0 px-2"
                                    style="flex: 0 0 33.3333%; box-sizing: border-box;"
                                >

                                    <article class="flex h-full min-h-[320px] flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                                        {{-- JENIS PEKERJAAN --}}

                                        <span class="w-fit rounded-full bg-blue-50 px-2.5 py-1 text-[9px] font-bold text-blue-600">

                                            {{ $position['employment_type'] ?? 'Full-time' }}

                                        </span>


                                        {{-- NAMA POSISI --}}

                                        <h3 class="mt-4 font-['Manrope'] text-sm font-extrabold text-[#172033]">

                                            {{ $position['name'] }}

                                        </h3>


                                        {{-- DESKRIPSI --}}

                                        <p class="mt-3 text-[10px] leading-[1.7] text-slate-500">

                                            {{ $position['description'] }}

                                        </p>


                                        {{-- KUALIFIKASI --}}

                                        <div class="mt-4 flex-1">

                                            <h4 class="mb-2 text-[9px] font-extrabold text-[#172033]">

                                                KUALIFIKASI UTAMA:

                                            </h4>

                                            <ul class="space-y-2 text-[10px] leading-relaxed text-slate-600">

                                                @foreach($position['qualifications'] as $qualification)

                                                    <li class="flex items-start gap-2">

                                                        <span class="mt-1 text-orange-500">

                                                            •

                                                        </span>

                                                        <span>

                                                            {{ $qualification }}

                                                        </span>

                                                    </li>

                                                @endforeach

                                            </ul>

                                        </div>


                                        {{-- STATUS LAMARAN --}}

                                        @if($activeApplication)

                                            @if(
                                                $activeApplication->job_type === 'staff' &&
                                                $activeApplication->position === $position['name']
                                            )

                                                <a
                                                    href="{{ route('pelamar.dashboard', ['tab' => 'lamaran']) }}"
                                                    class="mt-5 flex items-center justify-center rounded-lg bg-blue-50 px-4 py-2.5 text-[10px] font-bold text-blue-600"
                                                >

                                                    Sudah Dilamar

                                                </a>

                                            @else

                                                <div class="mt-5 flex items-center justify-center rounded-lg bg-red-50 px-4 py-2.5 text-[10px] font-bold text-red-500">

                                                    Pendaftaran Terkunci

                                                </div>

                                            @endif

                                        @else

                                            <a
                                                href="{{ route('persyaratan', [
                                                    'jenis' => 'staff',
                                                    'posisi' => $position['name']
                                                ]) }}"
                                                class="mt-5 flex items-center justify-center rounded-lg bg-blue-50 px-4 py-2.5 text-[10px] font-bold text-blue-600 transition hover:bg-blue-600 hover:text-white"
                                            >

                                                Lamar Posisi Ini

                                                <span class="ml-2">→</span>

                                            </a>

                                        @endif

                                    </article>

                                </div>

                            @endforeach

                        </div>

                    </div>


                    {{-- TOMBOL BERIKUTNYA --}}

                    <button
                        id="homeStaffNext"
                        type="button"
                        class="appearance-none border-0 bg-transparent p-0 outline-none flex h-10 w-10 shrink-0 items-center justify-center text-[#101a30] transition hover:text-orange-500 disabled:cursor-not-allowed disabled:opacity-25"
                        aria-label="Posisi berikutnya"
                    >

                        <svg
                            class="h-7 w-7"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >

                            <path d="m9 18 6-6-6-6"/>

                        </svg>

                    </button>

                </div>

            @else

                {{-- KONDISI JIKA TIDAK ADA LOWONGAN AKTIF --}}

                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center shadow-sm">

                    <h3 class="text-sm font-extrabold text-[#172033]">

                        Belum Ada Lowongan Tersedia

                    </h3>

                    <p class="mt-2 text-xs leading-relaxed text-slate-500">

                        Saat ini belum terdapat lowongan Staff Kantor yang dibuka.
                        Silakan kunjungi kembali untuk mendapatkan informasi terbaru.

                    </p>

                </div>

            @endif


            {{-- TOMBOL LIHAT SELENGKAPNYA --}}

            <div class="mt-8 flex justify-center">

                <a
                    href="{{ route('careers') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                >

                    Lihat Selengkapnya

                    <span>→</span>

                </a>

            </div>


            {{-- SCRIPT SLIDER STAFF --}}

            <script>

                document.addEventListener('DOMContentLoaded', function () {

                    const slider = document.getElementById('homeStaffSlider');

                    const track = document.getElementById('homeStaffTrack');

                    const prevButton = document.getElementById('homeStaffPrev');

                    const nextButton = document.getElementById('homeStaffNext');


                    if (!slider || !track || !prevButton || !nextButton) {

                        return;

                    }


                    const slides = Array.from(track.children);


                    if (slides.length === 0) return;


                    let currentIndex = 0;


                    function getVisibleSlides() {

                        if (window.innerWidth >= 1024) return 3;

                        if (window.innerWidth >= 640) return 2;

                        return 1;

                    }


                    function getMaxIndex() {

                        return Math.max(

                            0,

                            slides.length - getVisibleSlides()

                        );

                    }


                    function updateSlider() {

                        const visible = getVisibleSlides();


                        slides.forEach(function (slide) {

                            slide.style.flex = `0 0 ${100 / visible}%`;

                        });


                        currentIndex = Math.min(

                            currentIndex,

                            getMaxIndex()

                        );


                        const offset = slides[currentIndex].offsetLeft;


                        track.style.transform = `translateX(-${offset}px)`;


                        prevButton.disabled = currentIndex === 0;


                        nextButton.disabled = currentIndex >= getMaxIndex();

                    }


                    prevButton.addEventListener('click', function () {

                        if (currentIndex > 0) {

                            currentIndex--;

                            updateSlider();

                        }

                    });


                    nextButton.addEventListener('click', function () {

                        if (currentIndex < getMaxIndex()) {

                            currentIndex++;

                            updateSlider();

                        }

                    });


                    window.addEventListener('resize', updateSlider);


                    updateSlider();

                });

            </script>

        </div>


        {{-- =====================================================
             PANEL PROGRAM MAGANG
        ====================================================== --}}

        <div
            id="career-internship-panel"
            class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:mx-auto lg:max-w-[950px] [&[hidden]]:!hidden"
            role="tabpanel"
            aria-labelledby="tab-internship"
            hidden
        >


            {{-- =====================================================
                 MAGANG SMA/SMK
            ====================================================== --}}

            <article class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <span class="w-fit rounded-full bg-orange-50 px-3 py-1 text-[10px] font-bold text-orange-600">

                    Program Magang

                </span>


                <h3 class="mt-4 font-['Manrope'] text-sm font-extrabold text-[#172033]">

                    Magang SMA/SMK

                </h3>


                <p class="mt-3 text-[10px] leading-[1.7] text-slate-500">

                    Kesempatan bagi siswa SMA/SMK untuk memperoleh
                    pengalaman kerja secara langsung, mengenal
                    lingkungan profesional, serta mengembangkan
                    keterampilan dan kedisiplinan.

                </p>


                <div class="mt-4 flex-1">

                    <h4 class="mb-2 text-[9px] font-extrabold text-[#172033]">

                        KUALIFIKASI UMUM:

                    </h4>

                    <ul class="space-y-2 text-[10px] leading-relaxed text-slate-600">

                        <li>
                            Siswa aktif SMA/SMK atau sederajat
                        </li>

                        <li>
                            Memiliki kemauan belajar
                        </li>

                        <li>
                            Disiplin dan bertanggung jawab
                        </li>

                    </ul>

                </div>


                {{-- STATUS LAMARAN DAN PENDAFTARAN SMA/SMK --}}

                @if($activeApplication)

                    @if(
                        $activeApplication->job_type === 'internship' &&
                        $activeApplication->internship_category === 'Magang SMA/SMK'
                    )

                        <a
                            href="{{ route('pelamar.dashboard', ['tab' => 'lamaran']) }}"
                            class="mt-5 flex items-center justify-center gap-2 rounded-lg bg-blue-50 px-4 py-2.5 text-[10px] font-bold text-blue-600"
                        >

                            Sudah Dilamar

                        </a>

                    @else

                        <div class="mt-5 flex items-center justify-center rounded-lg bg-red-50 px-4 py-2.5 text-[10px] font-bold text-red-500">

                            Pendaftaran Terkunci

                        </div>

                    @endif


                {{-- PENDAFTARAN OFF DARI HRD --}}

                @elseif(!($internshipOpen['Magang SMA/SMK'] ?? false))

                    <div
                        class="mt-5 flex items-center justify-center rounded-lg bg-slate-100 px-4 py-2.5 text-[10px] font-bold text-slate-500"
                        aria-disabled="true"
                    >

                        Pendaftaran Ditutup

                    </div>


                {{-- PENDAFTARAN ON DARI HRD --}}

                @else

                    <a
                        href="{{ route('persyaratan', [
                            'jenis' => 'magang',
                            'kategori' => 'Magang SMA/SMK'
                        ]) }}"
                        class="mt-5 flex items-center justify-center gap-2 rounded-lg bg-orange-50 px-4 py-2.5 text-[10px] font-bold text-orange-600 transition hover:bg-orange-500 hover:text-white"
                    >

                        Informasi Pendaftaran

                        <span>→</span>

                    </a>

                @endif

            </article>


            {{-- =====================================================
                 MAGANG MAHASISWA
            ====================================================== --}}

            <article class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-[10px] font-bold text-blue-600">

                    Program Magang

                </span>


                <h3 class="mt-4 font-['Manrope'] text-sm font-extrabold text-[#172033]">

                    Magang Mahasiswa

                </h3>


                <p class="mt-2 text-[10px] leading-[1.7] text-slate-500">

                    Program pengembangan mahasiswa untuk memperoleh
                    pengalaman profesional, menerapkan ilmu
                    perkuliahan, serta memahami proses kerja
                    di lingkungan industri jasa keuangan.

                </p>


                <div class="mt-4 flex-1">

                    <h4 class="mb-2 text-[9px] font-extrabold text-[#172033]">

                        KUALIFIKASI UMUM:

                    </h4>


                    <ul class="space-y-2 text-[10px] leading-relaxed text-slate-600">

                        <li>
                            Mahasiswa aktif perguruan tinggi
                        </li>

                        <li>
                            Memiliki minat untuk belajar
                        </li>

                        <li>
                            Mampu bekerja sama dan bertanggung jawab
                        </li>

                    </ul>

                </div>


                {{-- STATUS LAMARAN DAN PENDAFTARAN MAHASISWA --}}

                @if($activeApplication)

                    @if(
                        $activeApplication->job_type === 'internship' &&
                        $activeApplication->internship_category === 'Magang Mahasiswa'
                    )

                        <a
                            href="{{ route('pelamar.dashboard', ['tab' => 'lamaran']) }}"
                            class="mt-5 flex items-center justify-center gap-2 rounded-lg bg-blue-50 px-4 py-2.5 text-[10px] font-bold text-blue-600"
                        >

                            Sudah Dilamar

                        </a>

                    @else

                        <div class="mt-5 flex items-center justify-center rounded-lg bg-red-50 px-4 py-2.5 text-[10px] font-bold text-red-500">

                            Pendaftaran Terkunci

                        </div>

                    @endif


                {{-- PENDAFTARAN OFF DARI HRD --}}

                @elseif(!($internshipOpen['Magang Mahasiswa'] ?? false))

                    <div
                        class="mt-5 flex items-center justify-center rounded-lg bg-slate-100 px-4 py-2.5 text-[10px] font-bold text-slate-500"
                        aria-disabled="true"
                    >

                        Pendaftaran Ditutup

                    </div>


                {{-- PENDAFTARAN ON DARI HRD --}}

                @else

                    <a
                        href="{{ route('persyaratan', [
                            'jenis' => 'magang',
                            'kategori' => 'Magang Mahasiswa'
                        ]) }}"
                        class="mt-5 flex items-center justify-center gap-2 rounded-lg bg-blue-50 px-4 py-2.5 text-[10px] font-bold text-blue-600 transition hover:bg-blue-600 hover:text-white"
                    >

                        Informasi Pendaftaran

                        <span>→</span>

                    </a>

                @endif

            </article>

        </div>

    </div>

</section>


{{-- =====================================================
     DOKUMENTASI MAGANG
====================================================== --}}

<section class="bg-[#f7f9fc] px-6 py-10 sm:px-8 lg:px-10">

    <div class="mx-auto w-full max-w-[1100px]">


        {{-- JUDUL --}}

        <div class="mb-6 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

            <div>

                <span class="mb-2 block text-[10px] font-extrabold tracking-widest text-orange-500">

                    DOKUMENTASI KEGIATAN

                </span>

                <h2 class="font-['Manrope'] text-2xl font-extrabold text-[#101b34] sm:text-3xl">

                    Dokumentasi Magang

                </h2>

                <p class="mt-2 max-w-xl text-xs leading-6 text-slate-500 sm:text-sm">

                    Mengabadikan pengalaman dan kebersamaan kegiatan magang.

                </p>

            </div>


            <a
                href="{{ route('dokumentasi') }}"
                class="inline-flex w-fit items-center gap-2 text-[11px] font-bold text-blue-600 transition hover:text-orange-500"
            >

                Lihat Semua Dokumentasi →

            </a>

        </div>


        {{-- SLIDER OTOMATIS --}}

        <div id="homeDocumentationSlider" class="w-full">

            <div class="overflow-hidden">

                <div
                    id="documentationTrack"
                    class="flex w-full transition-transform duration-700 ease-in-out"
                >

                    @php

                        $landscapeImages = [];

                        for ($i = 1; $i <= 18; $i++) {

                            $imagePath = 'images/Galeri Magang/Gambar' . $i . '.jpeg';

                            $fullPath = public_path($imagePath);

                            if (file_exists($fullPath)) {

                                $imageSize = getimagesize($fullPath);

                                if (
                                    $imageSize &&
                                    $imageSize[0] > $imageSize[1]
                                ) {

                                    $landscapeImages[] = $imagePath;

                                }

                            }

                        }

                    @endphp


                    @foreach($landscapeImages as $index => $image)

                        <div
                            class="shrink-0 px-2"
                            style="flex: 0 0 33.333%;"
                        >

                            <div class="mx-auto overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

                                <img
                                    src="{{ asset($image) }}"
                                    alt="Dokumentasi kegiatan magang {{ $index + 1 }}"
                                    loading="{{ $index < 3 ? 'eager' : 'lazy' }}"
                                    class="h-[180px] w-full object-cover sm:h-[190px]"
                                >

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>


            {{-- INDIKATOR --}}

            <div
                id="documentationDots"
                class="mt-5 flex justify-center gap-2"
                aria-label="Indikator slide"
            ></div>

        </div>

    </div>

</section>


{{-- =====================================================
     SCRIPT SLIDER DOKUMENTASI
====================================================== --}}

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const slider = document.getElementById('homeDocumentationSlider');

        const track = document.getElementById('documentationTrack');

        const dotsContainer = document.getElementById('documentationDots');


        if (!slider || !track || !dotsContainer) return;


        const slides = Array.from(track.children);


        // MENCEGAH ERROR JIKA FOTO DOKUMENTASI BELUM ADA.

        if (slides.length === 0) return;


        let currentIndex = 0;

        let timer = null;

        const interval = 5000;


        /*
        |--------------------------------------------------------------------------
        | JUMLAH SLIDE YANG DITAMPILKAN
        |--------------------------------------------------------------------------
        */

        function getVisibleSlides() {

            if (window.innerWidth >= 1024) return 3;

            if (window.innerWidth >= 640) return 2;

            return 1;

        }


        /*
        |--------------------------------------------------------------------------
        | BATAS SLIDE
        |--------------------------------------------------------------------------
        */

        function getMaxIndex() {

            return Math.max(

                0,

                slides.length - getVisibleSlides()

            );

        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE SLIDER
        |--------------------------------------------------------------------------
        */

        function updateSlider() {

            const visible = getVisibleSlides();


            slides.forEach(slide => {

                slide.style.flex = `0 0 ${100 / visible}%`;

            });


            currentIndex = Math.min(

                currentIndex,

                getMaxIndex()

            );


            const slideWidth = slides[0].getBoundingClientRect().width;


            track.style.transform =

                `translateX(-${currentIndex * slideWidth}px)`;


            createDots();

        }


        /*
        |--------------------------------------------------------------------------
        | INDIKATOR SLIDE
        |--------------------------------------------------------------------------
        */

        function createDots() {

            dotsContainer.innerHTML = '';


            for (let i = 0; i <= getMaxIndex(); i++) {

                const dot = document.createElement('span');


                dot.className =

                    'h-2 rounded-full transition-all duration-300 ' +

                    (

                        i === currentIndex

                            ? 'w-6 bg-orange-500'

                            : 'w-2 bg-slate-300'

                    );


                dotsContainer.appendChild(dot);

            }

        }


        /*
        |--------------------------------------------------------------------------
        | SLIDE BERIKUTNYA
        |--------------------------------------------------------------------------
        */

        function nextSlide() {

            currentIndex =

                currentIndex >= getMaxIndex()

                    ? 0

                    : currentIndex + 1;


            updateSlider();

        }


        /*
        |--------------------------------------------------------------------------
        | AUTOPLAY
        |--------------------------------------------------------------------------
        */

        function startSlider() {

            clearInterval(timer);

            timer = setInterval(nextSlide, interval);

        }


        /*
        |--------------------------------------------------------------------------
        | INITIALIZE
        |--------------------------------------------------------------------------
        */

        updateSlider();

        startSlider();

        window.addEventListener('resize', updateSlider);

    });

</script>

</div>

@endsection