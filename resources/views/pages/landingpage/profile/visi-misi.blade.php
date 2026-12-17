@extends('layouts.app')

@section('title', 'Visi dan Misi - SMAN 1 Pare')

@section('content')
    {{-- Hero Section (Selaras dengan halaman Profil & Sejarah) --}}
    <section class="relative bg-palette-midnight text-palette-mint py-14 lg:py-20 border-b border-palette-slate/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm bg-palette-slate text-palette-mint border border-palette-teal/40 mb-4">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">flag</span>
                    Profil Sekolah
                </span>
                <h1
                    class="font-display-hero-mobile lg:font-display-hero text-display-hero-mobile lg:text-display-hero text-palette-mint mb-4">
                    Visi dan Misi Sekolah
                </h1>
                <p class="font-body-lg text-body-lg text-palette-mint/85 leading-relaxed">
                    Arah kebijakan, komitmen pembinaan karakter, serta keunggulan akademik dan non-akademik SMA Negeri 1
                    Pare.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-4 text-body-sm text-palette-mint/90">
                    <a href="#bagian-visi"
                        class="inline-flex items-center gap-2 bg-palette-slate/70 hover:bg-palette-slate px-3.5 py-2 rounded-lg border border-palette-teal/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-palette-mint"
                            aria-hidden="true">visibility</span>
                        <span>Visi &amp; Indikator</span>
                    </a>
                    <a href="#bagian-misi"
                        class="inline-flex items-center gap-2 bg-palette-slate/70 hover:bg-palette-slate px-3.5 py-2 rounded-lg border border-palette-teal/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-palette-mint"
                            aria-hidden="true">task_alt</span>
                        <span>Misi Sekolah</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content Area --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 space-y-14">

        {{-- Section 1: Visi Utama & Indikator Visi (Grid 12 Kolom seperti Section 1 di Profil) --}}
        <section id="bagian-visi" aria-labelledby="heading-visi" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Pernyataan Visi --}}
            <div class="lg:col-span-7 bg-[#e3f4ed] border border-palette-teal/30 rounded-xl p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-2.5 mb-5">
                    <div
                        class="w-10 h-10 rounded-lg bg-palette-midnight text-palette-mint flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">target</span>
                    </div>
                    <div>
                        <h2 id="heading-visi" class="font-headline-md text-headline-md text-palette-midnight">Visi Sekolah
                        </h2>
                        <p class="text-body-sm text-palette-slate">Landasan arah pengembangan SMA Negeri 1 Pare</p>
                    </div>
                </div>

                <blockquote
                    class="bg-palette-midnight text-palette-mint rounded-xl p-6 border border-palette-slate font-headline-sm sm:text-headline-md leading-snug">
                    &ldquo;Menjadi sekolah yang berbasis Imtaq dan Iptek, Berprestasi yang Berbudi Pekerti Luhur.&rdquo;
                </blockquote>

                <p class="mt-5 text-body-md text-palette-midnight/90 leading-relaxed">
                    Pernyataan visi ini memadukan penguatan iman dan takwa, penguasaan ilmu pengetahuan dan teknologi,
                    serta pembentukan karakter luhur dalam keseharian warga sekolah.
                </p>
            </div>

            {{-- Indikator Visi (Card Gelap agar Kontras) --}}
            <div
                class="lg:col-span-5 bg-palette-midnight text-palette-mint rounded-xl p-6 sm:p-8 shadow-md border border-palette-slate">
                <h3 class="font-headline-sm text-headline-sm text-palette-mint mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-palette-mint" aria-hidden="true">checklist</span>
                    Indikator Visi
                </h3>

                @php
                    $indikatorVisi = [
                        'Unggul dalam kegiatan keagamaan',
                        'Unggul dalam perolehan NUN',
                        'Unggul dalam bidang olahraga',
                        'Unggul dalam bidang seni',
                        'Unggul dalam SNMPTN',
                        'Unggul dalam olimpiade sains dan komputer',
                    ];
                @endphp

                <ol class="space-y-3">
                    @foreach ($indikatorVisi as $index => $indikator)
                        <li class="flex items-start gap-3 p-3 rounded-lg bg-palette-slate/50 border border-palette-teal/25">
                            <span
                                class="w-6 h-6 rounded bg-palette-teal text-palette-midnight text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-body-sm sm:text-body-md text-palette-mint/95 leading-snug">
                                {{ $indikator }}
                            </span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Section 2: Misi Sekolah --}}
        <section id="bagian-misi" aria-labelledby="heading-misi"
            class="bg-[#e3f4ed] border border-palette-teal/30 rounded-xl p-6 sm:p-8 lg:p-10 shadow-sm">
            <div
                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 mb-6 border-b border-palette-teal/25">
                <div class="flex items-center gap-2.5">
                    <div
                        class="w-10 h-10 rounded-lg bg-palette-midnight text-palette-mint flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">route</span>
                    </div>
                    <div>
                        <h2 id="heading-misi" class="font-headline-md text-headline-md text-palette-midnight">Misi Sekolah
                        </h2>
                        <p class="text-body-sm text-palette-slate">Langkah strategis mewujudkan visi institusi</p>
                    </div>
                </div>
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-palette-midnight text-palette-mint text-label-sm self-start sm:self-auto">
                    <span class="material-symbols-outlined text-[16px] text-palette-mint"
                        aria-hidden="true">format_list_numbered</span>
                    4 Pokok Misi
                </span>
            </div>

            @php
                $misiSekolah = [
                    [
                        'kode' => '01',
                        'judul' => 'Pembelajaran dan Pembimbingan Efektif',
                        'deskripsi' =>
                            'Melaksanakan pembelajaran dan pembimbingan secara efektif sehingga setiap peserta didik dapat berkembang secara optimal.',
                    ],
                    [
                        'kode' => '02',
                        'judul' => 'Pengembangan Sarana dan Prasarana',
                        'deskripsi' => 'Menambah sarana prasarana sekolah secara optimal.',
                    ],
                    [
                        'kode' => '03',
                        'judul' => 'Pengembangan Diri dan Potensi Siswa',
                        'deskripsi' =>
                            'Melaksanakan kegiatan pengembangan diri secara optimal dalam rangka menggali potensi siswa.',
                    ],
                    [
                        'kode' => '04',
                        'judul' => 'Pembinaan Keagamaan Berkelanjutan',
                        'deskripsi' =>
                            'Melaksanakan bimbingan, diskusi, dan pelatihan untuk meningkatkan pemahaman, pengetahuan, dan pengamalan di bidang keagamaan secara terus-menerus.',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($misiSekolah as $misi)
                    <article class="flex items-start gap-4 p-5 rounded-xl bg-palette-mint/70 border border-palette-teal/30">
                        <span
                            class="w-9 h-9 rounded-lg bg-palette-midnight text-palette-mint font-headline-sm text-label-md font-bold flex items-center justify-center shrink-0">
                            {{ $misi['kode'] }}
                        </span>
                        <div>
                            <h3 class="font-title-md text-title-md text-palette-midnight mb-1">
                                {{ $misi['judul'] }}
                            </h3>
                            <p class="text-body-md text-palette-midnight/90 leading-relaxed">
                                {{ $misi['deskripsi'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

    </div>
@endsection
