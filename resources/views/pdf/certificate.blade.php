<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Sertifikat Magang - {{ $application->full_name }}</title>

<style>
@page {
    size: A4 landscape;
    margin: 0;
}

* {
    margin: 0;
    padding: 0;
}

html, body {
    width: 297mm;
    height: 210mm;
    font-family: DejaVu Sans, sans-serif;
    background: #ffffff;
    color: #26211d;
    overflow: hidden;
}

.certificate {
    position: relative;
    width: 297mm;
    height: 210mm;
    background: #ffffff;
    overflow: hidden;
}

/* ==========================
   BACKGROUND & BINGKAI SVG FULL
========================== */

.bg-ornament {
    position: absolute;
    top: 0;
    left: 0;
    width: 297mm;
    height: 210mm;
    z-index: 1;
}

/* ==========================
   KONTEN UTAMA
========================== */

.content {
    position: relative;
    z-index: 5;
    width: 253mm; /* 297mm - (22mm * 2) agar tidak meluber ke kanan */
    margin: 0 auto;
    text-align: center;
    padding-top: 16mm;
}

/* LOGO & IDENTITAS PERUSAHAAN */

.brand-table {
    margin: 0 auto;
    border-collapse: collapse;
}

.brand-table td {
    vertical-align: middle;
    padding: 0;
}

.logo {
    width: 21mm;
    height: auto;
    padding-right: 3.5mm;
}


/* IDENTITAS PERUSAHAAN */
.brand-name {
    text-align: left;
    font-family: DejaVu Serif, serif;
    font-size: 21px;
    line-height: 1.2;
    font-weight: bold;
    letter-spacing: 0.6px;
}

/* NOMOR DOKUMEN */
.document-number {
    display: inline-block;
    margin-top: 3.5mm;
    padding: 1.5mm 7mm;
    border: 1px solid #d4a84f;
    border-radius: 12px;
    background: #fffcf5;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.1px;
    color: #4a3f35;
}

/* JUDUL SERTIFIKAT */
.title {
    font-family: DejaVu Serif, serif;
    font-size: 38px;
    font-weight: bold;
    letter-spacing: 2px;
    color: #e85d1a;
    white-space: nowrap;
}

/* KETERANGAN PENERIMA */
.given-to {
    font-size: 15px;
    font-style: italic;
    color: #574f47;
}

/* NAMA PESERTA */
.participant {
    display: inline-block;
    margin-top: 2.5mm;
    padding: 0 12mm 2.5mm;
    min-width: 135mm;
    border-bottom: 1.8px solid #e85d1a;
    font-family: DejaVu Serif, serif;
    font-size: 35px;
    font-weight: bold;
    color: #3b2d22;
}

/* KETERANGAN PROGRAM */
.description {
    margin-top: 4.5mm;
    font-size: 15px;
    line-height: 1.6;
    color: #3b2d22;
}

/* NAMA PERUSAHAAN */
.company-text {
    margin-top: 1mm;
    font-family: DejaVu Serif, serif;
    font-size: 20px;
    font-weight: bold;
    letter-spacing: 0.9px;
    color: #b8862d;
}

/* LABEL PERIODE */
.period-badge {
    position: relative;
    z-index: 2;
    display: inline-block;
    background: #e85d1a;
    color: #ffffff;
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.3px;
    padding: 1.5mm 7mm;
    border-radius: 10px;
}

/* TANGGAL PERIODE */
.period-box {
    margin-top: -3.2mm;
    padding: 5.5mm 5mm 3.5mm;
    border: 1.2px solid #d4a84f;
    border-radius: 8px;
    background: #fffdf8;
    font-size: 15px;
    font-weight: bold;
    color: #26211d;
}


/* PENGATURAN JUDUL DAN ORNAMEN */
.title-table {
    margin: 4.5mm auto 0;
    border-collapse: collapse;
}

.title-table td {
    vertical-align: middle;
    padding: 0 3mm;
}

.title-flourish {
    width: 24mm;
    height: auto;
}

/* PENGATURAN PERIODE */
.period-wrapper {
    position: relative;
    width: 126mm;
    margin: 6.5mm auto 0;
}

/* PENGATURAN FOOTER */
.footer {
    width: 245mm;
    margin: 6.5mm auto 0;
    border-collapse: collapse;
    table-layout: fixed;
    page-break-inside: avoid;
}

.footer tr {
    page-break-inside: avoid;
}

.footer td {
    vertical-align: middle;
    text-align: center;
    padding: 0 3mm;
}

.footer .seal-column {
    width: 28%;
}

.footer .mentor-column {
    width: 44%;
    border-left: 1px solid #e5cfa0;
    border-right: 1px solid #e5cfa0;
}

.footer .date-column {
    width: 28%;
}

/* UKURAN MEDALI */
.seal-image {
    display: block;
    width: 38mm;
    height: auto;
    margin: 0 auto;
}

/* UKURAN TANDA TANGAN */
.signature {
    display: block;
    height: 30mm;
    width: auto;
    max-width: 55mm;
    margin: -2mm auto -5mm;
}

/* INFORMASI MENTOR */
.mentor-title {
    font-size: 15px;
    font-weight: bold;
    letter-spacing: 0.9px;
    color: #e85d1a;
}

.mentor-company {
    margin-top: 1mm;
    font-size: 12px;
    font-weight: bold;
    color: #8c7a65;
}

/* NAMA PENANDATANGAN */
.signature-name {
    width: 56mm;
    margin: 0 auto;
    padding-top: 1mm;
    border-top: 1.2px solid #d4a84f;
    font-size: 15px;
    font-weight: bold;
    color: #26211d;
}

/* LABEL TANGGAL TERBIT */
.date-label {
    font-size: 11px;
    font-weight: bold;
    letter-spacing: 1.1px;
    color: #b8862d;
}

/* TANGGAL TERBIT */
.date-value {
    margin-top: 1.8mm;
    font-size: 14px;
    font-weight: bold;
    color: #26211d;
}
</style>
</head>

<body>

@php
    // 1. SVG Latar Belakang: Bingkai Ganda, Sudut Berlian, Pita Sudut, Garis Aksen Oranye & Gelombang Halus
    $bgSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="1122.5" height="793.7" viewBox="0 0 1122.5 793.7">
        <defs>
            <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#e5be6b"/>
                <stop offset="50%" stop-color="#c9973e"/>
                <stop offset="100%" stop-color="#e2b963"/>
            </linearGradient>
        </defs>
        <rect width="1122.5" height="793.7" fill="#ffffff"/>

        <!-- Gelombang Guilloche Kanan Atas -->
        <g fill="none" stroke="#ebdcc0" stroke-width="1.2" opacity="0.75">
            <path d="M 780,0 C 830,140 990,150 1122.5,270"/>
            <path d="M 800,0 C 850,130 1005,140 1122.5,250"/>
            <path d="M 820,0 C 870,120 1020,130 1122.5,230"/>
            <path d="M 840,0 C 890,110 1035,120 1122.5,210"/>
            <path d="M 860,0 C 910,100 1050,110 1122.5,190"/>
            <path d="M 880,0 C 930,90 1065,100 1122.5,170"/>
            <path d="M 900,0 C 950,80 1080,90 1122.5,150"/>
            <path d="M 920,0 C 970,70 1095,80 1122.5,130"/>
        </g>

        <!-- Gelombang Guilloche Kiri Bawah -->
        <g fill="none" stroke="#ebdcc0" stroke-width="1.2" opacity="0.75">
            <path d="M 0,520 C 130,640 290,650 340,793.7"/>
            <path d="M 0,540 C 115,650 270,660 320,793.7"/>
            <path d="M 0,560 C 100,660 250,670 300,793.7"/>
            <path d="M 0,580 C 85,670 230,680 280,793.7"/>
            <path d="M 0,600 C 70,680 210,690 260,793.7"/>
            <path d="M 0,620 C 55,690 190,700 240,793.7"/>
            <path d="M 0,640 C 40,700 170,710 220,793.7"/>
            <path d="M 0,660 C 25,710 150,720 200,793.7"/>
        </g>

        <!-- Bingkai Ganda Emas -->
        <rect x="32" y="32" width="1058.5" height="729.7" fill="none" stroke="url(#goldGrad)" stroke-width="2.5"/>
        <rect x="44" y="44" width="1034.5" height="705.7" fill="none" stroke="#dfc07a" stroke-width="1.2"/>

        <!-- Garis Geometris Berlian Sudut -->
        <g fill="none" stroke="url(#goldGrad)" stroke-width="2">
            <!-- Kiri Atas -->
            <polyline points="32,125 125,32"/>
            <polyline points="44,142 142,44"/>
            <!-- Kanan Atas -->
            <polyline points="997.5,32 1090.5,125"/>
            <polyline points="980.5,44 1078.5,142"/>
            <!-- Kiri Bawah -->
            <polyline points="32,668.7 125,761.7"/>
            <polyline points="44,651.7 142,749.7"/>
            <!-- Kanan Bawah -->
            <polyline points="997.5,761.7 1090.5,668.7"/>
            <polyline points="980.5,749.7 1078.5,651.7"/>
        </g>
     
        <!-- PITA SUDUT BERGELOMBANG -->

        <!-- KIRI ATAS -->
        <path d="
            M 0,0
            L 285,0
            C 245,18 215,32 185,55
            C 145,85 125,125 85,155
            C 55,177 28,190 0,205
            Z"
            fill="#f6e7c1"/>

        <path d="
            M 0,0
            L 235,0
            C 205,18 178,38 153,62
            C 120,93 98,127 65,151
            C 42,168 20,180 0,190
            Z"
            fill="#d8ab52"/>

        <path d="
            M 0,0
            L 175,0
            C 150,15 128,34 108,55
            C 82,83 62,113 38,136
            C 24,149 12,158 0,165
            Z"
            fill="#e85d1a"/>


        <!-- KANAN ATAS -->
        <path d="
            M 1122.5,0
            L 837.5,0
            C 877.5,18 907.5,32 937.5,55
            C 977.5,85 997.5,125 1037.5,155
            C 1067.5,177 1094.5,190 1122.5,205
            Z"
            fill="#f6e7c1"/>

        <path d="
            M 1122.5,0
            L 887.5,0
            C 917.5,18 944.5,38 969.5,62
            C 1002.5,93 1024.5,127 1057.5,151
            C 1080.5,168 1102.5,180 1122.5,190
            Z"
            fill="#d8ab52"/>

        <path d="
            M 1122.5,0
            L 947.5,0
            C 972.5,15 994.5,34 1014.5,55
            C 1040.5,83 1060.5,113 1084.5,136
            C 1098.5,149 1110.5,158 1122.5,165
            Z"
            fill="#e85d1a"/>


        <!-- KIRI BAWAH -->
        <path d="
            M 0,793.7
            L 285,793.7
            C 245,775.7 215,761.7 185,738.7
            C 145,708.7 125,668.7 85,638.7
            C 55,616.7 28,603.7 0,588.7
            Z"
            fill="#f6e7c1"/>

        <path d="
            M 0,793.7
            L 235,793.7
            C 205,775.7 178,755.7 153,731.7
            C 120,700.7 98,666.7 65,642.7
            C 42,625.7 20,613.7 0,603.7
            Z"
            fill="#d8ab52"/>

        <path d="
            M 0,793.7
            L 175,793.7
            C 150,778.7 128,759.7 108,738.7
            C 82,710.7 62,680.7 38,657.7
            C 24,644.7 12,635.7 0,628.7
            Z"
            fill="#e85d1a"/>


        <!-- KANAN BAWAH -->
        <path d="
            M 1122.5,793.7
            L 837.5,793.7
            C 877.5,775.7 907.5,761.7 937.5,738.7
            C 977.5,708.7 997.5,668.7 1037.5,638.7
            C 1067.5,616.7 1094.5,603.7 1122.5,588.7
            Z"
            fill="#f6e7c1"/>

        <path d="
            M 1122.5,793.7
            L 887.5,793.7
            C 917.5,775.7 944.5,755.7 969.5,731.7
            C 1002.5,700.7 1024.5,666.7 1057.5,642.7
            C 1080.5,625.7 1102.5,613.7 1122.5,603.7
            Z"
            fill="#d8ab52"/>

        <path d="
            M 1122.5,793.7
            L 947.5,793.7
            C 972.5,778.7 994.5,759.7 1014.5,738.7
            C 1040.5,710.7 1060.5,680.7 1084.5,657.7
            C 1098.5,644.7 1110.5,635.7 1122.5,628.7
            Z"
            fill="#e85d1a"/>
    </svg>';

    // 2. SVG Ornamen Berikal Kiri & Kanan Judul
    $flourishLeftSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="95" height="26" viewBox="0 0 95 26">
        <path d="M92,13 C75,13 68,4 54,6 C42,8 40,20 51,21 C59,22 62,13 54,11 C46,9 32,22 16,19 C6,17 3,9 10,6 C15,4 20,8 17,12" fill="none" stroke="#cfa049" stroke-width="1.6" stroke-linecap="round"/>
        <circle cx="92" cy="13" r="2.2" fill="#cfa049"/>
    </svg>';

    $flourishRightSvg = '<svg xmlns="http://www.w3.org/2000/svg" width="95" height="26" viewBox="0 0 95 26">
        <path d="M3,13 C20,13 27,4 41,6 C53,8 55,20 44,21 C36,22 33,13 41,11 C49,9 63,22 79,19 C89,17 92,9 85,6 C80,4 75,8 78,12" fill="none" stroke="#cfa049" stroke-width="1.6" stroke-linecap="round"/>
        <circle cx="3" cy="13" r="2.2" fill="#cfa049"/>
    </svg>';
@endphp

<div class="certificate">

    <!-- BACKGROUND & BINGKAI ORNAMEN -->
    <img class="bg-ornament" src="data:image/svg+xml;base64,{{ base64_encode($bgSvg) }}" alt="">

    <!-- KONTEN -->
    <div class="content">

        <!-- IDENTITAS PERUSAHAAN -->
        <table class="brand-table">
            <tr>
                <td>
                    <img
                        class="logo"
                        src="{{ public_path('images/logo-ewf-transparent.png') }}"
                        alt="Logo EWF"
                    >
                </td>
                <td>
                    <div class="brand-name">
                        <div class="brand-dark">PT EQUITYWORLD</div>
                        <div class="brand-orange">FUTURES</div>
                    </div>
                </td>
            </tr>
        </table>

        <div class="document-number">
            NO. EWF/INT/{{ $application->id }}/{{ now()->format('Y') }}
        </div>

        <!-- JUDUL -->
        <table class="title-table">
            <tr>
                <td>
                    <img class="title-flourish" src="data:image/svg+xml;base64,{{ base64_encode($flourishLeftSvg) }}" alt="">
                </td>
                <td>
                    <div class="title">SERTIFIKAT MAGANG</div>
                </td>
                <td>
                    <img class="title-flourish" src="data:image/svg+xml;base64,{{ base64_encode($flourishRightSvg) }}" alt="">
                </td>
            </tr>
        </table>

        <!-- PENERIMA -->
        <div class="given-to">
            Diberikan kepada:
        </div>

        <div class="participant">
            {{ $application->full_name }}
        </div>

        <!-- PERNYATAAN -->
        <div class="description">
            Telah mengikuti dan menyelesaikan Program Magang di
            <div class="company-text">
                PT EQUITYWORLD FUTURES
            </div>
        </div>

        <!-- PERIODE MAGANG -->
        <div class="period-wrapper">
            <div class="period-badge">
                PERIODE MAGANG
            </div>
            <div class="period-box">
                {{ $application->internship_start_date ? \Carbon\Carbon::parse($application->internship_start_date)->locale('id')->translatedFormat('d F Y') : '-' }}
                &nbsp;&mdash;&nbsp;
                {{ $application->internship_end_date ? \Carbon\Carbon::parse($application->internship_end_date)->locale('id')->translatedFormat('d F Y') : '-' }}
            </div>
        </div>

        <!-- FOOTER -->
        <table class="footer">
            <tr>

                <!-- LENCANA PENGHARGAAN EWF -->     
                <td class="seal-column">
                    <img
                        class="seal-image"
                        src="{{ public_path('images/cert-seal.png') }}"
                        alt="Medali penghargaan EWF"
                    >
                </td>

                <!-- MENTOR -->
                <td class="mentor-column">
                    <div class="mentor-title">
                        MENTOR MAGANG
                    </div>

                    <div class="mentor-company">
                        PT EQUITYWORLD FUTURES
                    </div>

                    <img
                        class="signature"
                        src="{{ public_path('images/ttd.png') }}"
                        alt="Tanda tangan"
                    >

                    <div class="signature-name">
                        Firsa Setiawan
                    </div>
                </td>

                <!-- TANGGAL TERBIT -->
                <td class="date-column">
                    <div class="date-label">
                        DITERBITKAN PADA
                    </div>

                    <div class="date-value">
                        {{ ($issuedAt ?? now())->locale('id')->translatedFormat('d F Y') }}
                    </div>
                </td>

            </tr>
        </table>

    </div>

</div>

</body>
</html>