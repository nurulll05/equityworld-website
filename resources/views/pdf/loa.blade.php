
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Keterangan Magang - {{ $application->full_name }}</title>

    <style>
        @page {
            margin: 35px 45px;
        }

        body {
            font-family: "Times New Roman", serif;
            color: #000;
            font-size: 12px;
            line-height: 1.5;
        }

        * {
            font-family: "Times New Roman", serif;
        }

        /* HEADER DAN LOGO */
        .header {
            width: 100%;
            margin-bottom: 25px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
        }

        .header-right {
            width: 100%;
            text-align: right;
            vertical-align: top;
        }

        .logo {
            width: 95px;
            height: auto;
            display: block;
            margin-left: auto;
            margin-bottom: 3px;
        }

        .tagline {
            text-align: right;
            font-size: 11px;
            font-style: italic;
            font-weight: bold;
        }

        /* JUDUL SURAT */
        .document-title {
            text-align: center;
            margin: 20px 0 25px;
        }

        .document-title h2 {
            font-size: 16px;
            margin: 0;
            text-decoration: underline;
        }

        /* ISI SURAT */
        .content {
            text-align: justify;
        }

        .paragraph {
            text-indent: 25px;
            text-align: justify;
            margin: 12px 0;
        }

        /* TABEL IDENTITAS */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
        }

        .identity td {
            padding: 6px 5px;
            vertical-align: middle;
        }

        .identity-header td {
            text-align: center;
            font-weight: bold;
        }

        .identity-data td {
            text-align: center;
        }

        /* PERIODE MAGANG */
        .period-title {
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 5px;
        }

        .period-table {
            margin-top: 5px;
        }

        .period-table td {
            padding: 3px 4px;
        }

        .label {
            width: 165px;
        }

        .separator {
            width: 12px;
        }

        /* JADWAL KANTOR */
        .schedule-table {
            width: auto;
            margin: 5px 0 12px 0;
        }

        .schedule-table td {
            padding: 2px 4px;
        }

        /* KETENTUAN MAGANG */
        .rules-intro {
            text-indent: 25px;
            text-align: justify;
            margin: 12px 0 5px;
        }

        .rules-list {
            margin: 5px 0 12px 0;
            padding-left: 28px;
            text-align: justify;
        }

        .rules-list li {
            padding-left: 3px;
            margin-bottom: 6px;
        }
 
        /* BLOK TANDA TANGAN */
        .signature {
            width: 220px;
            margin-left: auto;
            margin-right: 0;
            margin-top: 25px;
            text-align: center;
        }

        /* TANGGAL TETAP */
        .signature-date {
            text-align: right;
            margin: 0 0 3px 0;
        }

        /* JABATAN DIGESER KE KANAN */
        .signature-details {
            position: relative;
            left: 50px;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        /* GAMBAR TANDA TANGAN */
        .signature-image-wrapper {
            position: relative;
            left: 55px;
            text-align: center;
            margin-top: -5px;
            margin-bottom: -40px;
            line-height: 1;
        }

        .signature-image {
            height: 120px;
            width: auto;
            max-width: 260px;
            display: inline-block;
        }

        /* NAMA PENANDATANGAN */
        .signer-name {
            position: relative;
            left: 50px;
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
            margin-top: 0;
            padding-top: 0;
        }
    </style>
</head>

<body>

    <!-- HEADER DAN LOGO -->
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 50%;"></td>

                <td class="header-right">
                    <img
                        src="{{ public_path('images/logo-ewf-transparent.png') }}"
                        class="logo"
                    >

                    <div class="tagline">
                        Strive For Solid Future
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- JUDUL SURAT -->
    <div class="document-title">
        <h2>SURAT KETERANGAN MAGANG</h2>
    </div>

    <div class="content">

        <p>
            Menyatakan bahwa:
        </p>

        <!-- IDENTITAS PESERTA -->
        <table class="identity" border="1">
            <tr class="identity-header">
                <td>NPM/NIS</td>
                <td>NAMA</td>
                <td>PRODI</td>
            </tr>

            <tr class="identity-data">
                <td>
                    {{ $application->npm ?? '-' }}
                </td>

                <td>
                    {{ $application->full_name }}
                </td>

                <td>
                    {{ $application->major ?? '-' }}
                </td>
            </tr>
        </table>

        <!-- KETERANGAN PENERIMAAN -->
        <p class="paragraph">
            Yang bersangkutan dinyatakan telah diterima sebagai peserta
            magang di PT Equityworld Futures (EWF) Trillium Surabaya,
            yang berasal dari Program Studi
            {{ $application->major ?? '-' }},
            {{ $application->university ?? '-' }},
            dengan periode pelaksanaan magang sebagai berikut:
        </p>

        <!-- PERIODE MAGANG -->
        <p class="period-title">
            PERIODE PELAKSANAAN MAGANG
        </p>

        <table class="period-table">
            <tr>
                <td class="label">Tanggal Mulai</td>
                <td class="separator">:</td>
                <td>
                    {{ $application->internship_start_date
                        ? \Carbon\Carbon::parse($application->internship_start_date)->locale('id')->translatedFormat('d F Y')
                        : '-' }}
                </td>
            </tr>

            <tr>
                <td class="label">Tanggal Selesai</td>
                <td class="separator">:</td>
                <td>
                    {{ $application->internship_end_date
                        ? \Carbon\Carbon::parse($application->internship_end_date)->locale('id')->translatedFormat('d F Y')
                        : '-' }}
                </td>
            </tr>
        </table>

        <!-- JADWAL KANTOR -->
        <p class="paragraph">
            Selama melaksanakan kegiatan magang, peserta diharapkan
            mengikuti jadwal kerja kantor sebagai berikut:
        </p>

        <table class="schedule-table">
            <tr>
                <td>Hari</td>
                <td>:</td>
                <td>Senin - Jumat</td>
            </tr>

            <tr>
                <td>Pukul</td>
                <td>:</td>
                <td>08.00 - 17.00 WIB</td>
            </tr>
        </table>

        <!-- KETENTUAN PESERTA MAGANG -->
        <p class="rules-intro">
            Kehadiran dan kedisiplinan peserta magang menjadi salah satu
            aspek penilaian terhadap kinerja selama melaksanakan kegiatan
            magang di perusahaan kami. Adapun ketentuan yang perlu
            diperhatikan adalah sebagai berikut:
        </p>

        <ol class="rules-list">
            <li>
                <strong>Kehadiran:</strong>
                Peserta magang wajib hadir sesuai dengan jadwal kerja
                yang telah ditetapkan, yaitu Senin sampai dengan Jumat,
                pukul 08.00–17.00 WIB, selama periode pelaksanaan magang.
            </li>

            <li>
                <strong>Kedisiplinan:</strong>
                Peserta magang diharapkan menjaga kedisiplinan,
                ketepatan waktu, serta mengikuti seluruh kegiatan
                dan arahan yang diberikan oleh pembimbing magang.
            </li>

            <li>
                <strong>Tata Tertib:</strong>
                Peserta magang wajib mematuhi peraturan, kebijakan,
                dan tata tertib yang berlaku di lingkungan
                PT Equityworld Futures.
            </li>

            <li>
                <strong>Penilaian:</strong>
                Kehadiran, kedisiplinan, tanggung jawab, dan
                pelaksanaan tugas menjadi bagian dari aspek
                penilaian kinerja peserta selama mengikuti
                kegiatan magang.
            </li>
        </ol>

        <!-- PENUTUP -->
        <p class="paragraph">
            Demikian surat keterangan ini kami sampaikan untuk dapat
            digunakan sebagaimana mestinya serta menjadi acuan dalam
            pelaksanaan kegiatan magang. Atas perhatian dan kerja sama
            Bapak/Ibu, kami ucapkan terima kasih.
        </p>

    </div>
    
<!-- TANDA TANGAN -->
<div class="signature">

    <!-- TANGGAL -->
    <p class="signature-date">
        Surabaya,
        {{ now()->locale('id')->translatedFormat('d F Y') }}
    </p>

    <!-- JABATAN -->
    <div class="signature-details">
        Supervisor Magang<br>
        PT Equityworld Futures
    </div>

    <!-- GAMBAR TANDA TANGAN -->
    <div class="signature-image-wrapper">
        <img
            src="{{ public_path('images/ttd.png') }}"
            class="signature-image"
        >
    </div>

    <!-- NAMA -->
    <div class="signer-name">
        Firsa Setiawan
    </div>

</div>

</body>
</html>
