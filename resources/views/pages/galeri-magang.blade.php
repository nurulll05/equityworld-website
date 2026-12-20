
@extends('layouts.app')

@section('title', 'Galeri Magang | PT Equityworld Futures')

@section('meta_description', 'Kenali Galeri Magang PT Equityworld Futures, wadah bagi generasi muda untuk belajar, mengembangkan potensi, dan memperoleh pengalaman di dunia kerja.')

@section('content')

{{-- HERO --}}
<section class="relative overflow-hidden bg-gradient-to-r from-[#102747] to-[#1c3e79] px-5 py-9 text-center md:py-12">
    <div class="mx-auto max-w-4xl">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-orange-400">
            Belajar, Berkembang, dan Bertumbuh
        </span>

        <h1 class="mt-3 text-3xl font-extrabold text-white md:text-5xl">
            Galeri Magang
        </h1>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-blue-100 md:text-base">
            Ruang bagi generasi muda untuk mengenal dunia kerja,
            mengembangkan potensi, dan mendapatkan pengalaman
            berharga dalam lingkungan profesional.
        </p>

        <p class="mt-5 text-sm font-semibold italic text-orange-300">
            "Mulai Langkahmu, Bangun Pengalaman, Raih Masa Depan."
        </p>
    </div>
</section>

{{-- LOGO DAN PENGENALAN --}}
<section class="bg-white px-5 py-8 md:py-10">
    <div class="mx-auto flex max-w-6xl flex-row items-center gap-5 md:gap-10">

        {{-- LOGO DI SEBELAH KIRI --}}
        <div
            class="shrink-0 overflow-hidden rounded-xl border border-slate-100 bg-white p-2 shadow-sm"
            style="width: min(28vw, 190px); min-width: 110px; aspect-ratio: 1 / 1; flex: 0 0 auto;"
        >
            <img
                src="{{ asset('images/GM.jpeg') }}"
                alt="Logo Galeri Magang"
                class="h-full w-full object-contain"
                loading="lazy"
            >
        </div>

        {{-- PENJELASAN DI SEBELAH KANAN --}}
        <div class="min-w-0 flex-1">
            <span class="inline-block rounded-full bg-orange-50 px-3 py-2 text-[9px] font-bold uppercase tracking-wider text-orange-600 md:px-4 md:text-[10px]">
                Tentang Galeri Magang
            </span>

            <h2 class="mt-3 text-lg font-extrabold leading-tight text-[#142b59] md:text-3xl">
                Tempat Belajar dan Mempersiapkan Diri Menuju Dunia Kerja
            </h2>

            <p class="mt-3 text-justify text-xs leading-relaxed text-slate-600 md:mt-5 md:text-sm">
                Galeri Magang merupakan wadah bagi mahasiswa dan pelajar
                untuk memperoleh pengalaman serta pembelajaran secara
                langsung di lingkungan kerja PT Equityworld Futures.
                Melalui kegiatan magang, peserta mendapatkan kesempatan
                untuk mengenal budaya kerja, memahami proses pekerjaan,
                dan menerapkan ilmu yang telah diperoleh selama masa pendidikan.
            </p>

            <p class="mt-3 text-justify text-xs leading-relaxed text-slate-600 md:mt-4 md:text-sm">
                Tidak hanya berfokus pada pengalaman kerja, Galeri Magang
                juga menjadi ruang bagi peserta untuk mengembangkan
                keterampilan, meningkatkan kepercayaan diri, melatih
                kedisiplinan, serta membangun kemampuan berkomunikasi
                dan bekerja sama. Kami percaya bahwa setiap pengalaman
                merupakan bagian penting dari proses bertumbuh dan
                mempersiapkan diri menghadapi dunia profesional.
            </p>
        </div>

    </div>
</section>

{{-- VISI DAN MISI BERDAMPINGAN --}}
<section class="bg-[#f3f7fd] px-5 py-8 md:py-10">
    <div class="mx-auto max-w-6xl">

        <div class="mb-6 text-center">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-orange-500">
                Arah dan Komitmen Kami
            </span>

            <h2 class="mt-2 text-2xl font-extrabold text-[#142b59] md:text-3xl">
                Visi dan Misi Galeri Magang
            </h2>
        </div>

        <div class="grid items-start gap-5 md:grid-cols-2">

            {{-- VISI --}}
            <article class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm md:p-8">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-[#1c3e79]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </div>

                <span class="mt-5 block text-xs font-bold uppercase tracking-wider text-orange-500">
                    Visi Kami
                </span>

                <h3 class="mt-2 text-xl font-extrabold text-[#142b59]">
                    Membangun Generasi Muda yang Siap Berkembang
                </h3>

                <p class="mt-4 text-sm leading-relaxed text-slate-600">
                    Menjadi wadah pengembangan generasi muda yang kompeten,
                    profesional, berintegritas, dan siap menghadapi tantangan
                    dunia kerja melalui pengalaman serta pembelajaran yang
                    berkelanjutan.
                </p>

            </article>


            {{-- MISI --}}
            <article class="rounded-2xl border border-orange-100 bg-white p-6 shadow-sm md:p-8">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <svg class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M9 6h11M9 12h11M9 18h11"/>
                        <path d="m3 6 1.5 1.5L7 5M3 12l1.5 1.5L7 11M3 18l1.5 1.5L7 17"/>
                    </svg>
                </div>

                <span class="mt-5 block text-xs font-bold uppercase tracking-wider text-orange-500">
                    Misi Kami
                </span>

                <h3 class="mt-2 text-xl font-extrabold text-[#142b59]">
                    Langkah Kami untuk Mendukung Perkembanganmu
                </h3>

                @php
                    $missions = [
                        'Memberikan kesempatan kepada mahasiswa dan pelajar untuk mengenal dunia kerja secara langsung.',
                        'Membantu peserta mengembangkan keterampilan dan potensi diri sesuai bidang pekerjaan.',
                        'Membentuk karakter yang disiplin, bertanggung jawab, dan memiliki etos kerja yang baik.',
                        'Mendorong peserta meningkatkan kemampuan komunikasi dan kerja sama tim.',
                        'Menciptakan pengalaman belajar yang aktif, produktif, dan bermanfaat.',
                        'Membekali peserta dengan wawasan dan pengalaman sebagai persiapan memasuki dunia profesional.',
                        'Mendorong lahirnya generasi muda yang mandiri, kreatif, dan siap menghadapi tantangan masa depan.',
                    ];
                @endphp

                <div class="mt-5 space-y-3">
                    @foreach ($missions as $index => $mission)
                        <div class="flex gap-3">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-orange-50 text-[10px] font-bold text-orange-600">
                                {{ $index + 1 }}
                            </span>

                            <p class="text-xs leading-relaxed text-slate-600">
                                {{ $mission }}
                            </p>
                        </div>
                    @endforeach
                </div>

            </article>

        </div>
    </div>
</section>


{{-- MENGAPA HARUS MAGANG --}}
<section class="bg-white px-5 py-8 md:py-10">
    <div class="mx-auto max-w-6xl">

        <div class="mx-auto mb-7 max-w-2xl text-center">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-orange-500">
                Saatnya Mengembangkan Potensimu
            </span>

            <h2 class="mt-2 text-2xl font-extrabold text-[#142b59] md:text-3xl">
                Mengapa Harus Magang di Galeri Magang?
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-slate-500">
                Karena pengalaman adalah salah satu bekal penting
                untuk mempersiapkan diri menghadapi dunia kerja.
            </p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

            {{-- PENGALAMAN --}}
            <article class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <svg class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="7" width="18" height="14" rx="2"/>
                        <path d="M8 7V4h8v3M3 12h18"/>
                    </svg>
                </div>

                <h3 class="mt-5 text-base font-bold text-[#142b59]">
                    Pengalaman Kerja Nyata
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Mengenal lingkungan kerja secara langsung dan memahami
                    bagaimana aktivitas profesional berlangsung.
                </p>
            </article>

            {{-- SKILL --}}
            <article class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-[#1c3e79]">
                    <svg class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>
                    </svg>
                </div>

                <h3 class="mt-5 text-base font-bold text-[#142b59]">
                    Pengembangan Skill
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Mengasah kemampuan teknis maupun keterampilan
                    interpersonal yang dibutuhkan di dunia kerja.
                </p>
            </article>

            {{-- RELASI --}}
            <article class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <svg class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5.5a3 3 0 0 1 0 5.8M18 14a5 5 0 0 1 3 5v1"/>
                    </svg>
                </div>

                <h3 class="mt-5 text-base font-bold text-[#142b59]">
                    Relasi dan Kolaborasi
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Memperluas koneksi serta belajar berinteraksi
                    dan bekerja sama dengan orang lain.
                </p>
            </article>

            {{-- PENGEMBANGAN DIRI --}}
            <article class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-[#1c3e79]">              
                <svg class="h-6 w-6" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round"
                    stroke-linejoin="round">
                    <path d="M12 3 14.5 4.5 17.5 4.5 19 7.5 21 10 20 13 20 16 17 17.5 15.5 20 12 19.5 9 20 7.5 17 4.5 15.5 4 12 3 9 5 6.5 7 4.5 10 4.5 12 3Z"/>
                    <path d="m9 12 2 2 4-4"/>
                    <path d="m9 19-1 3 4-2 4 2-1-3"/>
                </svg>

                </div>

                <h3 class="mt-5 text-base font-bold text-[#142b59]">
                    Pengembangan Diri
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                    Membangun rasa percaya diri, kedisiplinan,
                    tanggung jawab, dan kesiapan menghadapi tantangan.
                </p>
            </article>

        </div>
    </div>
</section>

{{-- PENUTUP --}}
<section class="bg-gradient-to-r from-[#102747] to-[#1c3e79] px-5 py-9 text-center md:py-11">
    <div class="mx-auto max-w-3xl">

        <h2 class="text-2xl font-extrabold text-white md:text-3xl">
            Siap Memulai Pengalaman Barumu?
        </h2>

        <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-blue-100">
            Jangan lewatkan kesempatan untuk belajar, berkembang,
            dan mengenal dunia profesional bersama Galeri Magang.
            Setiap langkah kecil hari ini dapat menjadi bekal
            berharga untuk masa depanmu.
        </p>

        <p class="mt-6 text-sm font-semibold italic text-orange-300">
            Mulai Langkahmu, Bangun Pengalaman, Raih Masa Depan.
        </p>

    </div>
</section>


{{-- FLOATING WHATSAPP --}}
<a
    href="https://wa.me/6289673014646"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="Hubungi Galeri Magang melalui WhatsApp"
    title="Hubungi Kami melalui WhatsApp"
    style="
        position: fixed !important;
        right: 6px !important;
        bottom: 24px !important;
        top: auto !important;
        z-index: 99999 !important;
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: #25D366;
        color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        text-decoration: none;
    "
>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 24 24"
        width="28"
        height="28"
        fill="currentColor"
    >
        <path d="M20.52 3.48A11.78 11.78 0 0 0 12.13 0C5.59 0 .26 5.33.26 11.87c0 2.09.55 4.13 1.59 5.94L.16 24l6.34-1.66a11.86 11.86 0 0 0 5.63 1.43h.01c6.54 0 11.87-5.33 11.87-11.87 0-3.17-1.23-6.15-3.49-8.42ZM12.14 21.75a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.76.99 1-3.67-.24-.38a9.83 9.83 0 0 1-1.51-5.23c0-5.46 4.44-9.9 9.9-9.9a9.84 9.84 0 0 1 7.01 2.91 9.84 9.84 0 0 1 2.9 7.02c0 5.46-4.44 9.9-9.9 9.9Zm5.43-7.41c-.3-.15-1.77-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.78-1.68-2.08-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.08-.8.37-.27.3-1.05 1.02-1.05 2.49s1.07 2.89 1.22 3.09c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.5 1.69.64.71.23 1.36.2 1.87.12.57-.08 1.77-.72 2.02-1.42.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
    </svg>
</a>

@endsection
