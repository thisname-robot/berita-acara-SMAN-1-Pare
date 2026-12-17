@extends('layouts.app')

@section('title', 'Logo Identitas - SMAN 1 Pare')

@section('content')
    {{-- Hero Section (Selaras dengan halaman Profil & Sejarah dan Visi & Misi) --}}
    <section class="relative bg-palette-midnight text-palette-mint py-14 lg:py-20 border-b border-palette-slate/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm bg-palette-slate text-palette-mint border border-palette-teal/40 mb-4">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
                    Profil Sekolah
                </span>
                <h1
                    class="font-display-hero-mobile lg:font-display-hero text-display-hero-mobile lg:text-display-hero text-palette-mint mb-4">
                    Logo Identitas SMAN 1 Pare
                </h1>
                <p class="font-body-lg text-body-lg text-palette-mint/85 leading-relaxed">
                    Makna simbolis warna, bentuk, dan komposisi tata letak lambang resmi SMA Negeri 1 Pare sebagai
                    cerminan nilai luhur dan semangat pendidikan.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-4 text-body-sm text-palette-mint/90">
                    <a href="#makna-warna"
                        class="inline-flex items-center gap-2 bg-palette-slate/70 hover:bg-palette-slate px-3.5 py-2 rounded-lg border border-palette-teal/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-palette-mint"
                            aria-hidden="true">palette</span>
                        <span>Makna Warna</span>
                    </a>
                    <a href="#bentuk-penataan"
                        class="inline-flex items-center gap-2 bg-palette-slate/70 hover:bg-palette-slate px-3.5 py-2 rounded-lg border border-palette-teal/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-palette-mint"
                            aria-hidden="true">architecture</span>
                        <span>Bentuk &amp; Penataan</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content Area --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 space-y-14">

        {{-- Section 1: Tampilan Lambang & Makna Warna (Grid 12 Kolom) --}}
        <section id="makna-warna" aria-labelledby="heading-logo-warna"
            class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Panel Tampilan Logo Resmi --}}
            <div
                class="lg:col-span-5 bg-palette-midnight text-palette-mint rounded-xl p-6 sm:p-8 shadow-md border border-palette-slate">
                <h2 id="heading-logo-warna"
                    class="font-headline-sm text-headline-sm text-palette-mint mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-palette-mint" aria-hidden="true">shield</span>
                    Lambang Institusi
                </h2>

                {{-- TODO: Ganti placeholder [LOGO SMAN 1 PARE] dengan tag <img> ber-width, height, dan alt aset logo resmi --}}
                <div
                    class="rounded-xl bg-palette-slate/50 border border-palette-teal/35 p-6 sm:p-8 flex flex-col items-center justify-center text-center">
                    <img src="{{ asset('assets/brand/SMAN 1 PARE.png') }}" alt="Logo Resmi SMA Negeri 1 Pare" width="160"
                        height="160" class="w-36 h-36 sm:w-40 sm:h-40 object-contain">
                    <span class="mt-4 text-label-sm text-palette-mint/80">
                        Lambang Resmi SMA Negeri 1 Pare
                    </span>
                </div>

                <p class="mt-5 text-body-sm text-palette-mint/80 leading-relaxed">
                    Seluruh unsur pada logo disusun secara simetris dan terarah untuk menggambarkan keseimbangan antara
                    nilai spiritual, keilmuan, dan pengabdian.
                </p>
            </div>

            {{-- Arti / Makna Warna --}}
            <div class="lg:col-span-7 bg-[#e3f4ed] border border-palette-teal/30 rounded-xl p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-2.5 mb-6">
                    <div
                        class="w-10 h-10 rounded-lg bg-palette-midnight text-palette-mint flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">palette</span>
                    </div>
                    <div>
                        <h2 class="font-headline-md text-headline-md text-palette-midnight">Arti dan Makna Warna</h2>
                        <p class="text-body-sm text-palette-slate">Filosofi lima warna utama pada logo SMA Negeri 1 Pare</p>
                    </div>
                </div>

                @php
                    $maknaWarna = [
                        [
                            'nama' => 'Merah',
                            'swatch' => 'bg-[#c62828]',
                            'makna' => 'Berani, cinta kasih, interes, semangat, menyala.',
                        ],
                        [
                            'nama' => 'Kuning',
                            'swatch' => 'bg-[#eab308]',
                            'makna' => 'Emas, mulia.',
                        ],
                        [
                            'nama' => 'Hitam',
                            'swatch' => 'bg-[#111827]',
                            'makna' => 'Keras, kuat, abadi.',
                        ],
                        [
                            'nama' => 'Biru',
                            'swatch' => 'bg-[#1d4ed8]',
                            'makna' => 'Angkasa, luas, sejuk, damai, tenteram.',
                        ],
                        [
                            'nama' => 'Putih',
                            'swatch' => 'bg-[#ffffff]',
                            'makna' => 'Bersih, suci, netral.',
                        ],
                    ];
                @endphp

                <ul class="space-y-3.5">
                    @foreach ($maknaWarna as $warna)
                        <li class="flex items-start gap-4 p-4 rounded-xl bg-palette-mint/70 border border-palette-teal/30">
                            <span
                                class="w-8 h-8 rounded-lg {{ $warna['swatch'] }} border border-palette-midnight/30 shrink-0 mt-0.5"
                                aria-hidden="true"></span>
                            <div>
                                <h3 class="font-title-md text-title-md text-palette-midnight">
                                    {{ $warna['nama'] }}
                                </h3>
                                <p class="text-body-md text-palette-midnight/90 mt-0.5">
                                    {{ $warna['makna'] }}
                                </p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- Section 2: Arti / Makna Bentuk dan Penataan --}}
        <section id="bentuk-penataan" aria-labelledby="heading-bentuk-penataan"
            class="bg-[#e3f4ed] border border-palette-teal/30 rounded-xl p-6 sm:p-8 lg:p-10 shadow-sm">
            <div
                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 mb-6 border-b border-palette-teal/25">
                <div class="flex items-center gap-2.5">
                    <div
                        class="w-10 h-10 rounded-lg bg-palette-midnight text-palette-mint flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">category</span>
                    </div>
                    <div>
                        <h2 id="heading-bentuk-penataan" class="font-headline-md text-headline-md text-palette-midnight">
                            Bentuk dan Penataan
                        </h2>
                        <p class="text-body-sm text-palette-slate">Susunan elemen geometris, simbol, dan tipografi logo</p>
                    </div>
                </div>
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-palette-midnight text-palette-mint text-label-sm self-start sm:self-auto">
                    <span class="material-symbols-outlined text-[16px] text-palette-mint"
                        aria-hidden="true">grid_view</span>
                    11 Unsur Tata Letak
                </span>
            </div>

            @php
                $elemenLogo = [
                    [
                        'kode' => '01',
                        'unsur' => 'Garis Tepi Luar Segilima Tegak',
                        'makna' =>
                            'Berpola segilima berdiri tegak dengan proposisi meninggi dan puncak salah satu sudutnya di atas, membentuk bangun rumah. Melambangkan bangun rumah atau keluarga besar SMA Negeri 1 Pare yang berfalsafah Pancasila.',
                    ],
                    [
                        'kode' => '02',
                        'unsur' => 'Tulisan SMA Negeri 1 Pare Melengkung',
                        'makna' =>
                            'Tulisan melengkung membentuk pola payung yang mengandung makna sebagai pengayoman atau pelindung.',
                    ],
                    [
                        'kode' => '03',
                        'unsur' => 'Bintang Bersudut Lima di Dalam Lingkaran',
                        'makna' => 'Mengandung makna kedaulatan tekad untuk mencapai cita-cita yang tinggi.',
                    ],
                    [
                        'kode' => '04',
                        'unsur' => 'Bidang Dasar Segilima Berwarna Biru',
                        'makna' =>
                            'Mengandung makna bahwa dengan berjiwa Pancasila, diharapkan kelak dapat hidup secara damai dan berhati sejuk di kancah yang luas.',
                    ],
                    [
                        'kode' => '05',
                        'unsur' => 'Dua Kelopak Bunga Kantil Berbentuk Kuncup Menyatu',
                        'makna' => 'Menggambarkan satu kesatuan jiwa raga dalam mencapai cita-cita agar tercapai.',
                    ],
                    [
                        'kode' => '06',
                        'unsur' => 'Lengan Sayap Mata Tombak Bermata Ganda & Kuncup Kantil',
                        'makna' =>
                            'Lengan sayap berbentuk mata tombak bermata ganda yang apabila disatukan dengan kuncup kantil menjadikan kuncup bunga sebagai mata tombak paling ujung. Bermakna semoga ilmu yang didapat dari SMA Negeri 1 Pare kelak menjadi senjata dalam mengarungi kehidupan.',
                    ],
                    [
                        'kode' => '07',
                        'unsur' => 'Tangkai Kantil Berupa Tiga Ring',
                        'makna' => 'Melambangkan bahwa belajar itu minimal harus tiga kali.',
                    ],
                    [
                        'kode' => '08',
                        'unsur' => 'Dua Sayap Mekar (Terbang)',
                        'makna' => 'Melambangkan sikap kemandirian.',
                    ],
                    [
                        'kode' => '09',
                        'unsur' => 'Ujung atau Mata Pena',
                        'makna' => 'Merupakan sarana utama dalam belajar.',
                    ],
                    [
                        'kode' => '10',
                        'unsur' => 'Buku Terbuka Berhuruf Morse & Tulisan Kab. Kediri',
                        'makna' =>
                            'Buku dalam posisi terbuka berhuruf morse berarti buku adalah guru yang canggih, sedangkan tulisan Kab. Kediri bertulis datar menunjukkan tempat atau domisili SMA Negeri 1 Pare.',
                    ],
                    [
                        'kode' => '11',
                        'unsur' => 'Komposisi atau Susunan Simetris',
                        'makna' => 'Mengandung makna keseimbangan yang prima.',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($elemenLogo as $item)
                    <article class="flex items-start gap-4 p-5 rounded-xl bg-palette-mint/70 border border-palette-teal/30">
                        <span
                            class="w-9 h-9 rounded-lg bg-palette-midnight text-palette-mint font-headline-sm text-label-md font-bold flex items-center justify-center shrink-0">
                            {{ $item['kode'] }}
                        </span>
                        <div>
                            <h3 class="font-title-md text-title-md text-palette-midnight mb-1">
                                {{ $item['unsur'] }}
                            </h3>
                            <p class="text-body-md text-palette-midnight/90 leading-relaxed">
                                {{ $item['makna'] }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

    </div>
@endsection
