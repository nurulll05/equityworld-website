
{{-- =====================================================
     DASHBOARD HRD - EQUITYWORLD FUTURES
     MAIN LAYOUT / VIEW UTAMA
====================================================== --}}

@php
    /*
    |--------------------------------------------------------------------------
    | DETEKSI JENIS REQUEST
    |--------------------------------------------------------------------------
    */

    $isAjaxRequest = request()->ajax();

    $pageTitle = $pageTitle ?? 'Dashboard HRD';

    $pageDescription = $pageDescription
        ?? 'Dashboard HRD Equityworld Futures.';
@endphp


{{-- =====================================================
     1. FULL PAGE RENDERING
     Dijalankan hanya pada request halaman biasa.
====================================================== --}}

@if (!$isAjaxRequest)

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}"
    >

    <meta
        name="description"
        content="{{ $pageDescription }}"
    >

    <meta
        name="robots"
        content="noindex, nofollow"
    >

    <title>
        {{ $pageTitle }} | Equityworld Futures
    </title>

    {{-- CSS DASHBOARD --}}
    @include('hrd.styles')

</head>

<body>

    {{-- APP SHELL --}}
    <div class="app-shell" id="appShell">

        {{-- SIDEBAR --}}
        @include('hrd.sidebar')

@endif


{{-- =====================================================
     2. KONTEN UTAMA
     Tetap tersedia untuk Full Page dan AJAX.
====================================================== --}}

<main
    class="main"
    id="mainContent"
>

    {{-- TOPBAR --}}
    @include('hrd.topbar')


    {{-- =================================================
         TUJUH HALAMAN DASHBOARD HRD

         1. Beranda HRD
         2. Data Pelamar
         3. Lowongan Kerja
         4. Formulir Magang
         5. Jadwal Seleksi
         6. Hasil Seleksi
         7. Laporan Rekrutmen
    ================================================== --}}

    @include('hrd.content')

</main>


{{-- =====================================================
     3. PENUTUP FULL PAGE RENDERING
====================================================== --}}

@if (!$isAjaxRequest)

    {{-- PENUTUP APP SHELL --}}
    </div>


    {{-- JAVASCRIPT DASHBOARD --}}
    @include('hrd.scripts')

</body>

</html>

@endif