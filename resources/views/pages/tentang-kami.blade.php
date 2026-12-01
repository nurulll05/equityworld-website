
@extends('layouts.app')

@section('title', 'Tentang Kami | PT Equityworld Futures')

@section('meta_description', 'Profil, sejarah, visi, misi, dan peluang karier di PT Equityworld Futures.')

@section('content')

{{-- HERO --}}
<section class="bg-gradient-to-r from-[#102747] to-[#1c3e79] px-5 py-12 text-center md:py-16">
    <div class="mx-auto max-w-5xl">
        <span class="mb-3 block text-xs font-bold uppercase tracking-widest text-orange-400">
            Profil Perusahaan
        </span>

        <h1 class="text-3xl font-extrabold text-white md:text-5xl">
            Tentang PT Equityworld Futures
        </h1>

        <p class="mt-3 text-sm text-blue-100 md:text-base">
            Mengenal lebih dekat perjalanan PT Equityworld Futures di Indonesia.
        </p>
    </div>
</section>

{{-- PROFIL PERUSAHAAN --}}
<section class="bg-[#e7f0f8] px-5 py-10 md:py-12">
    <div class="mx-auto grid max-w-6xl items-center gap-8 md:grid-cols-2 md:gap-10">

        {{-- FOTO LOBI --}}
        <div class="overflow-hidden rounded-xl shadow-lg">
            <img
                src="{{ asset('images/lobi.jpeg') }}"
                alt="Lobi kantor PT Equityworld Futures"
                class="h-64 w-full object-cover md:h-80"
                loading="lazy"
            >
        </div>

        {{-- DESKRIPSI PERUSAHAAN --}}
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-orange-500">
                Tentang Perusahaan
            </span>

            <h2 class="mt-2 font-serif text-2xl font-bold text-[#15385e] md:text-3xl">
                PT Equityworld Futures
            </h2>

            <p class="mt-1 font-serif text-sm italic text-orange-500">
                Profesional, Transparan, dan Berkelanjutan.
            </p>

            <p class="mt-4 text-justify text-sm leading-relaxed text-slate-600">
                PT Equityworld Futures (EWF) hadir sebagai mitra investasi
                yang mengutamakan kepercayaan dan profesionalisme di industri
                perdagangan berjangka. Dengan fokus pada kualitas layanan
                dan edukasi berkelanjutan, EWF membantu nasabah memahami
                peluang pasar secara lebih terarah dan aman.
            </p>

            <p class="mt-4 text-justify text-sm leading-relaxed text-slate-600">
                Sejak mulai beroperasi pada tahun 2005, EWF terus tumbuh
                dan memperluas jangkauan layanan hingga memiliki tujuh
                kantor operasional di Jakarta, Surabaya, Semarang, Manado,
                dan Cirebon. Kegiatan perusahaan dijalankan dengan
                memperhatikan ketentuan dan regulasi yang berlaku.
            </p>
        </div>

    </div>
</section>

{{-- VISI DAN MISI --}}
<section class="bg-white px-5 py-10 md:py-12">
    <div class="mx-auto grid max-w-6xl gap-5 md:grid-cols-2">

        {{-- VISI --}}
        <article class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg md:p-8">

            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-[#142b59]">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-7 w-7"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <circle cx="12" cy="12" r="6"/>
                    <circle cx="12" cy="12" r="2"/>
                </svg>
            </div>

            <h3 class="text-lg font-bold text-[#142b59]">
                Visi Perusahaan
            </h3>

            <p class="mt-3 text-justify text-base leading-relaxed text-slate-600">
                Menjadi perusahaan pialang berjangka yang unggul dan
                terpercaya, dengan standar operasional yang modern,
                transparan, serta memberikan nilai strategis bagi
                perkembangan industri dan perekonomian nasional.
            </p>

        </article>

        {{-- MISI --}}
        <article class="rounded-xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg md:p-8">

            <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-orange-500">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="h-7 w-7"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">
                    <rect x="4" y="3" width="16" height="18" rx="2"/>
                    <path d="M9 3.5h6"/>
                    <path d="m8 12 2.5 2.5L16 9"/>
                    <path d="M8 18h8"/>
                </svg>
            </div>

            <h3 class="text-lg font-bold text-[#142b59]">
                Misi Perusahaan
            </h3>

            <ul class="mt-3 space-y-2.5 text-sm leading-relaxed text-slate-500">
                <li class="flex gap-2 text-justify">
                    <span class="font-bold text-orange-500">✓</span>
                    Menyediakan layanan perdagangan berjangka yang profesional,
                    aman, dan berintegritas tinggi.
                </li>

                <li class="flex gap-2 text-justify">
                    <span class="font-bold text-orange-500">✓</span>
                    Mengembangkan kualitas sumber daya manusia untuk
                    menghadirkan layanan yang kompeten.
                </li>

                <li class="flex gap-2 text-justify">
                    <span class="font-bold text-orange-500">✓</span>
                    Mengimplementasikan tata kelola perusahaan yang transparan
                    dan akuntabel.
                </li>

                <li class="flex gap-2 text-justify">
                    <span class="font-bold text-orange-500">✓</span>
                    Memperluas akses edukasi serta literasi perdagangan
                    berjangka kepada masyarakat.
                </li>

                <li class="flex gap-2 text-justify">
                    <span class="font-bold text-orange-500">✓</span>
                    Mengoptimalkan teknologi untuk mendukung operasional
                    dan pengalaman nasabah secara efisien.
                </li>
            </ul>

        </article>

    </div>
</section>

{{-- KEUNGGULAN BERGABUNG --}}
<section class="bg-[#e7f0f8] px-5 py-12 md:py-16">
    <div class="mx-auto max-w-6xl">

        <div class="mx-auto mb-9 max-w-2xl text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-orange-500">
                Kesempatan dan Pengembangan Karier
            </span>

            <h2 class="mt-2 text-xl font-extrabold leading-tight text-[#142b59] md:text-2xl lg:text-[28px]">
                Mengapa Bergabung dengan PT Equityworld Futures?
            </h2>

            <p class="mt-2 text-xs leading-relaxed text-slate-600">
                Menjadi bagian dari PT Equityworld Futures merupakan
                kesempatan untuk mengembangkan kemampuan, memperluas
                pengalaman, dan membangun perjalanan karier profesional.
            </p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">

            {{-- PENGEMBANGAN KARIER --}}
            <article class="rounded-xl border border-blue-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-orange-500">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M3 17l6-6 4 4 8-8"/>
                        <path d="M15 7h6v6"/>
                    </svg>
                </div>

                <h3 class="text-base font-bold text-[#142b59]">
                    Kesempatan Mengembangkan Karier
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-600 text-justify">
                    Mendapatkan kesempatan untuk mengembangkan potensi,
                    meningkatkan pengalaman, dan membangun jenjang karier
                    di lingkungan perusahaan.
                </p>
            </article>

            {{-- KOMPETENSI --}}
            <article class="rounded-xl border border-blue-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 3v12"/>
                        <path d="m7 10 5 5 5-5"/>
                        <path d="M5 21h14"/>
                        <path d="M7 18h10"/>
                    </svg>
                </div>

                <h3 class="text-base font-bold text-[#142b59]">
                    Pengembangan Kompetensi
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-600 text-justify">
                    Meningkatkan kemampuan, pengetahuan, dan keterampilan
                    melalui proses pembelajaran serta pengalaman kerja
                    secara langsung.
                </p>
            </article>

            {{-- PENGALAMAN --}}
            <article class="rounded-xl border border-blue-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-500">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect x="3" y="7" width="18" height="14" rx="2"/>
                        <path d="M8 7V4h8v3"/>
                        <path d="M3 12h18"/>
                    </svg>
                </div>

                <h3 class="text-base font-bold text-[#142b59]">
                    Pengalaman Kerja Profesional
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-600 text-justify">
                    Memperoleh pengalaman dalam lingkungan kerja
                    profesional serta memahami proses dan tanggung jawab
                    dalam dunia kerja.
                </p>
            </article>

            {{-- RELASI --}}
            <article class="rounded-xl border border-blue-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3 20v-1a6 6 0 0 1 12 0v1"/>
                        <path d="M16 5.5a3 3 0 0 1 0 5.8"/>
                        <path d="M18 14a5 5 0 0 1 3 5v1"/>
                    </svg>
                </div>

                <h3 class="text-base font-bold text-[#142b59]">
                    Relasi dan Kolaborasi
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-600 text-justify">
                    Memperluas jaringan profesional, membangun hubungan
                    kerja yang positif, serta belajar berkolaborasi
                    dengan berbagai tim.
                </p>
            </article>

            {{-- LINGKUNGAN KERJA --}}
            <article class="rounded-xl border border-blue-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </div>

                <h3 class="text-base font-bold text-[#142b59]">
                    Lingkungan Kerja Kolaboratif
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-600 text-justify">
                    Berkesempatan bekerja bersama rekan dan tim
                    profesional dalam suasana yang mendorong komunikasi
                    serta kerja sama.
                </p>
            </article>

            {{-- PENGEMBANGAN DIRI --}}
            <article class="rounded-xl border border-blue-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M12 3v18"/>
                        <path d="M3 12h18"/>
                        <path d="m5 5 14 14"/>
                        <path d="M19 5 5 19"/>
                    </svg>
                </div>

                <h3 class="text-base font-bold text-[#142b59]">
                    Pengembangan Karakter
                </h3>

                <p class="mt-2 text-xs leading-relaxed text-slate-600 text-justify">
                    Membentuk sikap disiplin, tanggung jawab, komunikasi,
                    dan kepercayaan diri sebagai bekal menghadapi
                    tantangan profesional.
                </p>
            </article>

        </div>
    </div>
</section>

@endsection
