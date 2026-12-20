
@extends('layouts.app')

@section('title', 'Dokumentasi Magang | PT Equityworld Futures')

@section('meta_description', 'Dokumentasi kegiatan magang di PT Equityworld Futures.')

@section('content')

@php
    $totalPhotos = 18;
@endphp

<div class="min-h-screen bg-white">

    {{-- HERO --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-[#102746] via-[#142f5b] to-[#1d4385]">

        <div class="absolute inset-0 bg-[radial-gradient(#ffffff_1px,transparent_1px)] bg-[size:25px_25px] opacity-10"></div>

        <div class="relative mx-auto max-w-7xl px-5 py-12 text-center sm:py-16">

            <span class="inline-flex rounded-full border border-orange-400/30 bg-orange-500/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-orange-400">
                Galeri Kegiatan
            </span>

            <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-white sm:text-4xl md:text-5xl">
                Dokumentasi Magang
            </h1>

            <p class="mx-auto mt-4 max-w-2xl text-sm leading-7 text-blue-100 sm:text-base">
                Mengabadikan pengalaman dan kebersamaan kegiatan magang di Galeri Magang.
            </p>

        </div>

    </section>


    {{-- GALERI DOKUMENTASI --}}
    <section class="mx-auto max-w-7xl px-5 pb-16 pt-12">

        {{-- JUDUL GALERI --}}
        <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">

            <div>

                <p class="text-xs font-bold uppercase tracking-widest text-orange-500">
                    Momen dan Pengalaman
                </p>

                <h2 class="mt-2 text-2xl font-extrabold text-[#102b52] sm:text-3xl">
                    Galeri Kegiatan Magang
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Kumpulan dokumentasi kegiatan selama menjalani program magang di PT. Equityworld Futures.
                </p>

            </div>

            {{-- JUMLAH FOTO --}}
            <div class="inline-flex w-fit items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-[#102b52]">

                <svg class="h-4 w-4 text-orange-500"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8">
                    <rect x="3" y="3" width="18" height="18" rx="3"/>
                    <circle cx="8.5" cy="8.5" r="1.5"/>
                    <path d="m21 15-5-5L5 21"/>
                </svg>

                {{ $totalPhotos }} Foto Dokumentasi

            </div>

        </div>
    
        {{-- MASONRY GRID PINTEREST --}}
        <div class="mx-auto w-full max-w-6xl">

            <div
                id="pinterestGallery"
                class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4"
                style="grid-auto-rows: 4px;"
            >

                @for ($i = 1; $i <= $totalPhotos; $i++)

                    <div class="gallery-card min-w-0 overflow-hidden rounded-xl">

                        <img
                            src="{{ asset('images/Galeri Magang/Gambar' . $i . '.jpeg') }}"
                            alt="Dokumentasi kegiatan magang {{ $i }}"
                            loading="lazy"
                            class="block h-auto w-full rounded-xl object-cover shadow-sm transition duration-300 hover:shadow-lg"
                        >

                    </div>

                @endfor

            </div>

        </div>

        {{-- PENUTUP --}}
        <div class="mt-12 rounded-2xl border border-blue-100 bg-[#f1f6ff] px-5 py-6 text-center sm:px-8">

            <h3 class="text-lg font-bold text-[#102b52]">
                Setiap Momen Menjadi Pengalaman
            </h3>

            <p class="mx-auto mt-2 max-w-none text-sm leading-6 text-slate-600">
                Dokumentasi ini menjadi bagian dari perjalanan, pembelajaran, dan pengalaman selama menjalani kegiatan magang di Galeri Magang.
            </p>

        </div>

    </section>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const gallery = document.getElementById('pinterestGallery');

    if (!gallery) return;

    const cards = gallery.querySelectorAll('.gallery-card');
    const rowGap = 16;

    function resizeGallery() {

        const styles = window.getComputedStyle(gallery);
        const gap = parseFloat(styles.rowGap) || rowGap;

        cards.forEach(card => {

            const img = card.querySelector('img');

            if (!img.complete || !img.naturalHeight) return;

            const imageHeight = img.getBoundingClientRect().width
                * (img.naturalHeight / img.naturalWidth);

            const rowHeight = parseFloat(styles.gridAutoRows) || 5;

            const span = Math.ceil((imageHeight + gap) / (rowHeight + gap));

            card.style.gridRowEnd = `span ${span}`;

        });
    }

    cards.forEach(card => {

        const img = card.querySelector('img');

        if (img.complete) {
            resizeGallery();
        } else {
            img.addEventListener('load', resizeGallery);
        }

    });

    window.addEventListener('resize', resizeGallery);

});
</script>
@endsection
