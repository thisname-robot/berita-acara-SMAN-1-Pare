@extends('layouts.app')

@section('title', 'Profil & Sejarah - SMAN 1 Pare')

@section('content')
    {{-- Hero Section (Menggunakan Midnight Navy #131b2b & Slate #2f4a63) --}}
    <section class="relative bg-palette-midnight text-palette-mint py-14 lg:py-20 border-b border-palette-slate/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm bg-palette-slate text-palette-mint border border-palette-teal/40 mb-4">
                    <span class="material-symbols-outlined text-[16px]">school</span>
                    Profil Sekolah
                </span>
                <h1
                    class="font-display-hero-mobile lg:font-display-hero text-display-hero-mobile lg:text-display-hero text-palette-mint mb-4">
                    SMA Negeri 1 Pare
                </h1>
                <p class="font-body-lg text-body-lg text-palette-mint/85 leading-relaxed">
                    Mengenal perjalanan sejarah, identitas institusi, sarana prasarana, serta estafet kepemimpinan
                    SMA Negeri 1 Pare sejak berdiri pada tahun 1962 hingga saat ini.
                </p>

                {{-- Info Singkat Lokasi --}}
                <div class="mt-6 flex flex-wrap items-center gap-4 text-body-sm text-palette-mint/90">
                    <div
                        class="inline-flex items-center gap-2 bg-palette-slate/60 px-3.5 py-2 rounded-lg border border-palette-teal/30">
                        <span class="material-symbols-outlined text-[18px] text-palette-teal">location_on</span>
                        <span>Jl. Pahlawan Kusuma Bangsa No. 41, Pare, Kab. Kediri</span>
                    </div>
                    <div
                        class="inline-flex items-center gap-2 bg-palette-slate/60 px-3.5 py-2 rounded-lg border border-palette-teal/30">
                        <span class="material-symbols-outlined text-[18px] text-palette-teal">history_edu</span>
                        <span>Berdiri Sejak 1962</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content Area (Terang dengan latar #cfeae0 & Card #131b2b / #2f4a63) --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 space-y-14">

        {{-- Section 1: Sejarah Singkat & Timeline --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Narasi Sejarah --}}
            <div class="lg:col-span-7 bg-[#e3f4ed] border border-palette-teal/30 rounded-xl p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-2.5 mb-5">
                    <div
                        class="w-10 h-10 rounded-lg bg-palette-midnight text-palette-mint flex items-center justify-center">
                        <span class="material-symbols-outlined">menu_book</span>
                    </div>
                    <div>
                        <h2 class="font-headline-md text-headline-md text-palette-midnight">Sejarah Singkat</h2>
                        <p class="text-body-sm text-palette-slate">Perjalanan berdirinya SMA Negeri 1 Pare</p>
                    </div>
                </div>

                <div class="article-content text-body-md text-palette-midnight/90 leading-relaxed space-y-4">
                    <p>
                        Sejak tahun <strong>1962</strong>, muncul inisiatif dari masyarakat Kota Pare bersama Pemerintah
                        Daerah
                        Kabupaten Kediri untuk mendirikan Sekolah Lanjutan Atas (SMA) di Pare, mengingat banyaknya lulusan
                        SMP yang kesulitan melanjutkan pendidikan ke jenjang menengah atas. Melalui diskusi dan upaya
                        bersama,
                        dibentuklah <strong>Yayasan Dwikora</strong> berdasarkan Akta Notaris R. Suroso tanggal
                        10 Oktober 1964 Nomor 6.
                    </p>
                    <p>
                        Pada tahun 1962 tersebut didirikan <strong>SMA Dwikora</strong> dengan Kepala Sekolah pertama
                        <strong>Bapak Syamsudin (Alm.)</strong>. Kegiatan belajar mengajar awalnya menumpang di SD Pare III,
                        V,
                        dan VI dekat Ringin Budho Pare pada sore hari hingga tahun 1964. Pada tahun 1964, yayasan berhasil
                        membeli tanah dan membangun gedung sendiri di Jalan Kediri dekat Stadion Canda Bhirawa Pare—yang
                        kini
                        beralamat di <strong>Jalan Pahlawan Kusuma Bangsa No. 41 Pare</strong>.
                    </p>
                    <p>
                        Pada <strong>1 Januari 1967</strong>, SMA Dwikora resmi dinegerikan menjadi <strong>SMA Negeri No.
                            390</strong>
                        berdasarkan Keputusan Departemen Pendidikan dan Kebudayaan tanggal 9 Desember 1967 Nomor:
                        060/D/2/67,
                        dengan Kepala Sekolah Bapak Muljono Mardi Siswoyo yang kemudian dilanjutkan oleh Bapak Bijono, BA.
                        Selanjutnya pada 2 Juli 1973 (Akta Notaris R. Suroso No. 1), Yayasan Dwikora berganti nama menjadi
                        <strong>Yayasan Pendidikan Canda Bhirawa</strong>.
                    </p>
                    <p>
                        Pada tahun 1974, pemerintah mendirikan SMPP (Sekolah Menengah Persiapan Pembangunan) di Desa Pelem
                        Pare
                        dengan Kepala Sekolah Drs. Soekaton, sementara gedung yayasan digunakan oleh siswa kelas 1 SMPP
                        (pagi)
                        dan SMEA 17 Pare (sore). Kemudian pada <strong>30 Juli 1980</strong> (SK Mendikbud Nomor:
                        0206/0/1980),
                        pemerintah mendirikan kembali <strong>SMA Negeri Pare</strong> yang menempati gedung milik Yayasan
                        Dwikora /
                        Yayasan Canda Bhirawa hingga kini.
                    </p>
                    <p>
                        Dalam perkembangannya, nama sekolah mengalami beberapa penyesuaian nomenklatur: berubah menjadi
                        <strong>SMA Negeri 1 Pare</strong> pada tahun <strong>1989</strong>, menjadi <strong>SMU Negeri 1
                            Pare</strong>
                        pada tahun <strong>1997</strong>, dan kembali menjadi <strong>SMA Negeri 1 Pare</strong> pada tahun
                        <strong>2004</strong> sampai sekarang.
                    </p>
                </div>
            </div>

            {{-- Milestone / Tonggak Sejarah (Card Gelap agar Kontras) --}}
            <div
                class="lg:col-span-5 bg-palette-midnight text-palette-mint rounded-xl p-6 sm:p-8 shadow-md border border-palette-slate">
                <h3 class="font-headline-sm text-headline-sm text-palette-mint mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-palette-teal">timeline</span>
                    Tonggak Sejarah
                </h3>

                <ol class="relative border-s border-palette-teal/40 ms-3 space-y-6">
                    <li class="ms-6">
                        <span
                            class="absolute -start-2.5 flex h-5 w-5 items-center justify-center rounded-full bg-palette-teal ring-4 ring-palette-midnight"></span>
                        <span class="text-label-sm text-palette-teal font-semibold">1962 – 1964</span>
                        <h4 class="font-title-md text-title-md text-palette-mint mt-0.5">Pendirian SMA Dwikora</h4>
                        <p class="text-body-sm text-palette-mint/80 mt-1">
                            Didirikan dengan kepala sekolah Bapak Syamsudin (Alm.), sebelum akhirnya memiliki gedung sendiri
                            di Jl. Pahlawan Kusuma Bangsa No. 41 Pare.
                        </p>
                    </li>
                    <li class="ms-6">
                        <span
                            class="absolute -start-2.5 flex h-5 w-5 items-center justify-center rounded-full bg-palette-teal ring-4 ring-palette-midnight"></span>
                        <span class="text-label-sm text-palette-teal font-semibold">1 Januari 1967</span>
                        <h4 class="font-title-md text-title-md text-palette-mint mt-0.5">Resmi Menjadi SMA Negeri</h4>
                        <p class="text-body-sm text-palette-mint/80 mt-1">
                            Dinegerikan sebagai SMA Negeri No. 390 berdasarkan SK Depdikbud No. 060/D/2/67.
                        </p>
                    </li>
                    <li class="ms-6">
                        <span
                            class="absolute -start-2.5 flex h-5 w-5 items-center justify-center rounded-full bg-palette-teal ring-4 ring-palette-midnight"></span>
                        <span class="text-label-sm text-palette-teal font-semibold">30 Juli 1980</span>
                        <h4 class="font-title-md text-title-md text-palette-mint mt-0.5">SMA Negeri Pare</h4>
                        <p class="text-body-sm text-palette-mint/80 mt-1">
                            Didirikan kembali melalui SK Mendikbud No. 0206/0/1980 di lokasi gedung Yayasan Canda Bhirawa.
                        </p>
                    </li>
                    <li class="ms-6">
                        <span
                            class="absolute -start-2.5 flex h-5 w-5 items-center justify-center rounded-full bg-palette-teal ring-4 ring-palette-midnight"></span>
                        <span class="text-label-sm text-palette-teal font-semibold">1989 – 2004</span>
                        <h4 class="font-title-md text-title-md text-palette-mint mt-0.5">Transformasi Nama Institusi</h4>
                        <p class="text-body-sm text-palette-mint/80 mt-1">
                            SMA Negeri 1 Pare (1989), sempat menjadi SMU Negeri 1 Pare (1997), dan kembali menjadi SMA
                            Negeri 1 Pare sejak 2004.
                        </p>
                    </li>
                </ol>
            </div>
        </section>

        {{-- Section 2: Data Luas Tanah & Bangunan --}}
        <section>
            <div class="mb-6">
                <h2 class="font-headline-md text-headline-md text-palette-midnight">Sarana, Lahan & Bangunan</h2>
                <p class="text-body-md text-palette-slate mt-1">Data luas tanah dan fasilitas fisik milik SMA Negeri 1 Pare
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-palette-midnight text-palette-mint rounded-xl p-5 border border-palette-slate shadow-sm">
                    <div
                        class="w-9 h-9 rounded-lg bg-palette-slate flex items-center justify-center text-palette-mint mb-3">
                        <span class="material-symbols-outlined text-[20px]">landscape</span>
                    </div>
                    <p class="text-label-sm text-palette-teal">Luas Tanah (Bersertifikat)</p>
                    <p class="font-headline-md text-headline-md text-palette-mint mt-1">6.165 m²</p>
                </div>

                <div class="bg-palette-slate text-palette-mint rounded-xl p-5 border border-palette-teal/30 shadow-sm">
                    <div
                        class="w-9 h-9 rounded-lg bg-palette-midnight/50 flex items-center justify-center text-palette-mint mb-3">
                        <span class="material-symbols-outlined text-[20px]">apartment</span>
                    </div>
                    <p class="text-label-sm text-palette-mint/80">Luas Bangunan</p>
                    <p class="font-headline-md text-headline-md text-palette-mint mt-1">2.257 m²</p>
                </div>

                <div class="bg-palette-slate text-palette-mint rounded-xl p-5 border border-palette-teal/30 shadow-sm">
                    <div
                        class="w-9 h-9 rounded-lg bg-palette-midnight/50 flex items-center justify-center text-palette-mint mb-3">
                        <span class="material-symbols-outlined text-[20px]">park</span>
                    </div>
                    <p class="text-label-sm text-palette-mint/80">Luas Halaman</p>
                    <p class="font-headline-md text-headline-md text-palette-mint mt-1">1.973 m²</p>
                </div>

                <div class="bg-palette-slate text-palette-mint rounded-xl p-5 border border-palette-teal/30 shadow-sm">
                    <div
                        class="w-9 h-9 rounded-lg bg-palette-midnight/50 flex items-center justify-center text-palette-mint mb-3">
                        <span class="material-symbols-outlined text-[20px]">sports_soccer</span>
                    </div>
                    <p class="text-label-sm text-palette-mint/80">Lapangan Olahraga</p>
                    <p class="font-headline-md text-headline-md text-palette-mint mt-1">1.935 m²</p>
                </div>

                <div class="bg-palette-slate text-palette-mint rounded-xl p-5 border border-palette-teal/30 shadow-sm">
                    <div
                        class="w-9 h-9 rounded-lg bg-palette-midnight/50 flex items-center justify-center text-palette-mint mb-3">
                        <span class="material-symbols-outlined text-[20px]">fence</span>
                    </div>
                    <p class="text-label-sm text-palette-mint/80">Pagar Tembok Keliling</p>
                    <p class="font-headline-md text-headline-md text-palette-mint mt-1">400 m²</p>
                </div>
            </div>
        </section>

        {{-- Section 3: Daftar Kepala Sekolah --}}
        <section class="bg-[#e3f4ed] border border-palette-teal/30 rounded-xl overflow-hidden shadow-sm">
            <div
                class="p-6 sm:p-8 border-b border-palette-teal/20 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="font-headline-md text-headline-md text-palette-midnight">Daftar Kepala Sekolah</h2>
                    <p class="text-body-sm text-palette-slate mt-1">
                        Estafet kepemimpinan SMA Negeri 1 Pare sejak tahun 1980
                    </p>
                </div>
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-palette-midnight text-palette-mint text-label-sm self-start sm:self-auto">
                    <span class="material-symbols-outlined text-[16px] text-palette-teal">groups</span>
                    17 Periode Kepemimpinan
                </span>
            </div>

            @php
                $kepalaSekolah = [
                    ['no' => 1, 'nama' => 'Drs. Soekaton', 'mulai' => '1980', 'sampai' => '1981', 'ket' => 'PLH'],
                    [
                        'no' => 2,
                        'nama' => 'Genot Soekono, BA',
                        'mulai' => '1981',
                        'sampai' => '1983',
                        'ket' => 'Mutasi ke SMAN 4 Kodya Kediri',
                    ],
                    [
                        'no' => 3,
                        'nama' => 'Nangin, BA',
                        'mulai' => '1983',
                        'sampai' => '1989',
                        'ket' => 'Mutasi ke SMAN Kertosono',
                    ],
                    [
                        'no' => 4,
                        'nama' => 'Drs. Basuki Ramelan',
                        'mulai' => '1989',
                        'sampai' => '1992',
                        'ket' => 'Pensiun per 1 Januari 1992',
                    ],
                    [
                        'no' => 5,
                        'nama' => 'IG.BI. Soebeno, BA',
                        'mulai' => '1992',
                        'sampai' => '1995',
                        'ket' => 'Mutasi ke SMAN 4 Kodya Kediri',
                    ],
                    [
                        'no' => 6,
                        'nama' => "Drs. Sami'an",
                        'mulai' => '1995',
                        'sampai' => '1997',
                        'ket' => 'Promosi Pengawas',
                    ],
                    [
                        'no' => 7,
                        'nama' => 'Drs. Koesno Roediwingkono',
                        'mulai' => '1997',
                        'sampai' => '1998',
                        'ket' => 'Mutasi ke SMUN 6 Kodya Kediri',
                    ],
                    [
                        'no' => 8,
                        'nama' => 'Drs. Sukadi, M.M',
                        'mulai' => '1998',
                        'sampai' => '2001',
                        'ket' => 'Diangkat Ka.Sub.Din',
                    ],
                    [
                        'no' => 9,
                        'nama' => 'Drs. Muh. Kardiyono, M.M',
                        'mulai' => '2001',
                        'sampai' => '2004',
                        'ket' => 'Diangkat Ka.Sub.Din',
                    ],
                    [
                        'no' => 10,
                        'nama' => 'Dra. Hj. Dewi Masitah',
                        'mulai' => '2004',
                        'sampai' => '2009',
                        'ket' => 'Mutasi ke SMAN 2 Pare',
                    ],
                    [
                        'no' => 11,
                        'nama' => 'Drs. H. Sugiarto, M.M',
                        'mulai' => '2009',
                        'sampai' => '2011',
                        'ket' => 'Mutasi ke SMAN 1 Kandat',
                    ],
                    [
                        'no' => 12,
                        'nama' => 'Drs. Suhadi, M.M',
                        'mulai' => '2011',
                        'sampai' => '2013',
                        'ket' => 'Mutasi ke SMAN 2 Pare',
                    ],
                    [
                        'no' => 13,
                        'nama' => 'Roziq, S.Pd, M.Si.',
                        'mulai' => '2013',
                        'sampai' => '2018',
                        'ket' => 'Mutasi ke SMAN 2 Kota Kediri',
                    ],
                    [
                        'no' => 14,
                        'nama' => 'Drs. Mohamad Tohir M.Pd.I',
                        'mulai' => '2018',
                        'sampai' => '2019',
                        'ket' => 'Mutasi SMAN 7 Kota Kediri',
                    ],
                    [
                        'no' => 15,
                        'nama' => 'Drs. Margo utomo M.Pd',
                        'mulai' => '2019',
                        'sampai' => '2021',
                        'ket' => 'Mutasi SMAN 6 Kota Kediri',
                    ],
                    [
                        'no' => 16,
                        'nama' => 'Drs. Tajuddin Subekti M.Si.',
                        'mulai' => '2021',
                        'sampai' => '2025',
                        'ket' => 'Pensiun per 1 November 2025',
                    ],
                    [
                        'no' => 17,
                        'nama' => 'Sukamto, S.Pd.',
                        'mulai' => '2025',
                        'sampai' => 'Sekarang',
                        'ket' => 'Kepala SMAN 1 Pare saat ini',
                    ],
                ];
            @endphp

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-palette-midnight text-palette-mint text-label-sm uppercase">
                            <th class="py-3.5 px-4 sm:px-6 w-14">No</th>
                            <th class="py-3.5 px-4 sm:px-6">Nama Kepala Sekolah</th>
                            <th class="py-3.5 px-4 sm:px-6 w-36">Masa Tugas</th>
                            <th class="py-3.5 px-4 sm:px-6">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-palette-teal/20 text-body-md text-palette-midnight">
                        @foreach ($kepalaSekolah as $ks)
                            <tr class="hover:bg-palette-teal/15 transition-colors">
                                <td class="py-3.5 px-4 sm:px-6 font-medium text-palette-slate">{{ $ks['no'] }}</td>
                                <td class="py-3.5 px-4 sm:px-6 font-semibold">{{ $ks['nama'] }}</td>
                                <td class="py-3.5 px-4 sm:px-6">
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded bg-palette-slate text-palette-mint text-label-sm">
                                        {{ $ks['mulai'] }} – {{ $ks['sampai'] }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-palette-slate">{{ $ks['ket'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

    </div>
@endsection
