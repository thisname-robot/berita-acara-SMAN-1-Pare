@extends('layouts.app')

@section('title', 'Peraturan Akademik & Tata Tertib - SMAN 1 Pare')

@section('content')
    {{-- Hero Section (Selaras dengan halaman Profil, Visi Misi & Logo) --}}
    <section class="relative bg-palette-midnight text-palette-mint py-14 lg:py-20 border-b border-palette-slate/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <span
                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-label-sm bg-palette-slate text-palette-mint border border-palette-teal/40 mb-4">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">gavel</span>
                    Pedoman Sekolah 2026/2027
                </span>
                <h1
                    class="font-display-hero-mobile lg:font-display-hero text-display-hero-mobile lg:text-display-hero text-palette-mint mb-4">
                    Peraturan Akademik &amp; Tata Tertib
                </h1>
                <p class="font-body-lg text-body-lg text-palette-mint/85 leading-relaxed">
                    Pedoman resmi ketentuan masuk sekolah, seragam, kewajiban, larangan, hak peserta didik, serta sistem
                    poin pelanggaran dan penghargaan SMA Negeri 1 Pare.
                </p>

                <div class="mt-6 flex flex-wrap items-center gap-3 text-body-sm text-palette-mint/90">
                    <a href="#jam-masuk"
                        class="inline-flex items-center gap-2 bg-palette-slate/70 hover:bg-palette-slate px-3.5 py-2 rounded-lg border border-palette-teal/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-palette-mint"
                            aria-hidden="true">schedule</span>
                        <span>Masuk &amp; Jam Belajar</span>
                    </a>
                    <a href="#kewajiban-seragam"
                        class="inline-flex items-center gap-2 bg-palette-slate/70 hover:bg-palette-slate px-3.5 py-2 rounded-lg border border-palette-teal/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-palette-mint"
                            aria-hidden="true">checkroom</span>
                        <span>Seragam &amp; Kewajiban</span>
                    </a>
                    <a href="#pelanggaran"
                        class="inline-flex items-center gap-2 bg-palette-slate/70 hover:bg-palette-slate px-3.5 py-2 rounded-lg border border-palette-teal/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-palette-mint" aria-hidden="true">rule</span>
                        <span>Poin Pelanggaran</span>
                    </a>
                    <a href="#penghargaan"
                        class="inline-flex items-center gap-2 bg-palette-slate/70 hover:bg-palette-slate px-3.5 py-2 rounded-lg border border-palette-teal/30 transition-colors">
                        <span class="material-symbols-outlined text-[18px] text-palette-mint"
                            aria-hidden="true">workspace_premium</span>
                        <span>Penghargaan</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content Area --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16 space-y-14">

        {{-- Section 1: Dasar Hukum & Hal Masuk Sekolah (Grid 12 Kolom) --}}
        <section id="jam-masuk" aria-labelledby="heading-masuk" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Hal Masuk Sekolah --}}
            <div class="lg:col-span-7 bg-[#e3f4ed] border border-palette-teal/30 rounded-xl p-6 sm:p-8 shadow-sm">
                <div class="flex items-center gap-2.5 mb-6">
                    <div
                        class="w-10 h-10 rounded-lg bg-palette-midnight text-palette-mint flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined" aria-hidden="true">schedule</span>
                    </div>
                    <div>
                        <h2 id="heading-masuk" class="font-headline-md text-headline-md text-palette-midnight">
                            II. Hal Masuk Sekolah
                        </h2>
                        <p class="text-body-sm text-palette-slate">Jadwal kehadiran, jam pelajaran, dan ketentuan izin</p>
                    </div>
                </div>

                <div class="overflow-x-auto mb-6">
                    <table class="w-full text-left border-collapse rounded-lg overflow-hidden">
                        <thead>
                            <tr class="bg-palette-midnight text-palette-mint text-label-sm">
                                <th class="py-3 px-4">Hari</th>
                                <th class="py-3 px-4">Waktu</th>
                                <th class="py-3 px-4">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody
                            class="divide-y divide-palette-teal/20 text-body-sm sm:text-body-md text-palette-midnight bg-palette-mint/60">
                            <tr>
                                <td class="py-3 px-4 font-semibold">Senin</td>
                                <td class="py-3 px-4">06.45 - 07.45<br>07.45 - 15.15</td>
                                <td class="py-3 px-4">Upacara Bendera<br>Jam I s.d. X</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold">Selasa s.d. Kamis</td>
                                <td class="py-3 px-4">07.00 - 15.15</td>
                                <td class="py-3 px-4">Jam I s.d. X</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold">Jum'at</td>
                                <td class="py-3 px-4">07.00 - 15.45</td>
                                <td class="py-3 px-4">Jam I s.d. X</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <ol class="space-y-3 text-body-md text-palette-midnight/90 list-decimal list-inside leading-relaxed">
                    <li>Bel masuk dibunyikan pukul <strong>07.00 WIB</strong>; peserta didik hadir maksimal pukul
                        <strong>06.45 WIB</strong> (15 menit sebelum bel).</li>
                    <li>Sebelum pembelajaran dimulai, peserta didik berdoa bersama dilanjutkan menyanyikan lagu Indonesia
                        Raya 3 stanza dengan sikap sempurna.</li>
                    <li>Peserta didik dinyatakan terlambat apabila hadir setelah bel masuk dibunyikan (saat lagu Indonesia
                        Raya berkumandang) dan wajib melapor ke petugas piket.</li>
                    <li>
                        Konsekuensi keterlambatan (berlaku satu tahun): menjadi petugas upacara berikutnya, membuat karya
                        berupa puisi/artikel/pantun, atau sesuai kesepakatan tim tatib dengan siswa bersangkutan.
                    </li>
                    <li>Ketidakhadiran karena sakit atau keperluan penting wajib disertai informasi tertulis dari orang
                        tua/wali paling lambat <strong>14.30 WIB</strong> (lebih dari itu dicatat alpa/A).</li>
                    <li>Meninggalkan kelas saat jam pelajaran wajib seizin guru kelas disertai surat izin; meninggalkan
                        sekolah wajib seizin guru kelas, BK, guru piket, dan wakil kepala sekolah.</li>
                    <li>Kegiatan pembelajaran diakhiri dengan doa dan menyanyikan salah satu lagu daerah atau nasional.</li>
                </ol>
            </div>

            {{-- Dasar Hukum (Card Gelap agar Kontras) --}}
            <div
                class="lg:col-span-5 bg-palette-midnight text-palette-mint rounded-xl p-6 sm:p-8 shadow-md border border-palette-slate">
                <h2 class="font-headline-sm text-headline-sm text-palette-mint mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-palette-mint" aria-hidden="true">balance</span>
                    I. Dasar Hukum
                </h2>

                <ol class="space-y-3 text-body-sm sm:text-body-md text-palette-mint/90">
                    <li class="flex items-start gap-3 p-3.5 rounded-lg bg-palette-slate/50 border border-palette-teal/25">
                        <span
                            class="w-6 h-6 rounded bg-palette-teal text-palette-midnight text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                        <span>Undang-Undang No. 20 Tahun 2003 tentang Sistem Pendidikan Nasional.</span>
                    </li>
                    <li class="flex items-start gap-3 p-3.5 rounded-lg bg-palette-slate/50 border border-palette-teal/25">
                        <span
                            class="w-6 h-6 rounded bg-palette-teal text-palette-midnight text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                        <span>Peraturan Pemerintah No. 19 Tahun 2005 tentang Standar Nasional Pendidikan Pasal 52 poin
                            G.</span>
                    </li>
                    <li class="flex items-start gap-3 p-3.5 rounded-lg bg-palette-slate/50 border border-palette-teal/25">
                        <span
                            class="w-6 h-6 rounded bg-palette-teal text-palette-midnight text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                        <span>Permendikbud No. 45 Tahun 2014 tentang Pakaian Seragam Sekolah.</span>
                    </li>
                    <li class="flex items-start gap-3 p-3.5 rounded-lg bg-palette-slate/50 border border-palette-teal/25">
                        <span
                            class="w-6 h-6 rounded bg-palette-teal text-palette-midnight text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">4</span>
                        <span>Undang-Undang No. 24 Tahun 2009 tentang Bendera, Bahasa, dan Lambang Negara.</span>
                    </li>
                    <li class="flex items-start gap-3 p-3.5 rounded-lg bg-palette-slate/50 border border-palette-teal/25">
                        <span
                            class="w-6 h-6 rounded bg-palette-teal text-palette-midnight text-label-sm font-bold flex items-center justify-center shrink-0 mt-0.5">5</span>
                        <span>Surat Edaran Menteri Pendidikan Dasar dan Menengah RI Nomor 18 Tahun 2026 tentang Pembatasan
                            Penggunaan Gawai di Satuan Pendidikan.</span>
                    </li>
                </ol>

                <div class="mt-6 pt-5 border-t border-palette-teal/30 text-body-sm text-palette-mint/80">
                    <p>Ditetapkan di Kediri, <strong>13 Juli 2026</strong></p>
                    <p class="mt-1 font-semibold text-palette-mint">Sukamto, S.Pd.</p>
                    <p>Kepala SMA Negeri 1 Pare &middot; NIP. 19700720 199702 1 005</p>
                </div>
            </div>
        </section>

        {{-- Section 2: Kewajiban, Seragam & Atribut --}}
        <section id="kewajiban-seragam" aria-labelledby="heading-seragam"
            class="bg-[#e3f4ed] border border-palette-teal/30 rounded-xl p-6 sm:p-8 lg:p-10 shadow-sm space-y-8">
            <div class="flex items-center gap-2.5 pb-5 border-b border-palette-teal/25">
                <div
                    class="w-10 h-10 rounded-lg bg-palette-midnight text-palette-mint flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined" aria-hidden="true">checkroom</span>
                </div>
                <div>
                    <h2 id="heading-seragam" class="font-headline-md text-headline-md text-palette-midnight">
                        III. Kewajiban &amp; Ketentuan Seragam
                    </h2>
                    <p class="text-body-sm text-palette-slate">Jadwal pakaian harian, sepatu, kaos kaki, rambut, dan tata
                        krama</p>
                </div>
            </div>

            {{-- Jadwal Seragam Harian --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="bg-palette-midnight text-palette-mint rounded-xl p-5 border border-palette-slate">
                    <p class="text-label-sm text-palette-teal">Senin &amp; Selasa</p>
                    <p class="font-title-md text-title-md mt-1">Putih Abu-Abu</p>
                    <p class="text-body-sm text-palette-mint/80 mt-2">Atribut lengkap, sepatu hitam/pantofel, kaos kaki
                        putih. Upacara wajib topi pet, ikat pinggang hitam, dasi.</p>
                </div>
                <div class="bg-palette-slate text-palette-mint rounded-xl p-5 border border-palette-teal/30">
                    <p class="text-label-sm text-palette-mint/80">Rabu</p>
                    <p class="font-title-md text-title-md mt-1">Pakaian Khas Cream</p>
                    <p class="text-body-sm text-palette-mint/80 mt-2">Sepatu warna bebas (bukan slop/sandal), kaos kaki
                        bebas rapi di atas mata kaki.</p>
                </div>
                <div class="bg-palette-slate text-palette-mint rounded-xl p-5 border border-palette-teal/30">
                    <p class="text-label-sm text-palette-mint/80">Kamis</p>
                    <p class="font-title-md text-title-md mt-1">Batik SMAN 1 Pare</p>
                    <p class="text-body-sm text-palette-mint/80 mt-2">Batik berkarakter sekolah, sepatu hitam/pantofel, kaos
                        kaki putih.</p>
                </div>
                <div class="bg-palette-slate text-palette-mint rounded-xl p-5 border border-palette-teal/30">
                    <p class="text-label-sm text-palette-mint/80">Kamis Minggu I</p>
                    <p class="font-title-md text-title-md mt-1">Adat / Lurik Kediri</p>
                    <p class="text-body-sm text-palette-mint/80 mt-2">Pakaian budaya adat atau khas Kab. Kediri minimal baju
                        lurik sesuai norma kesopanan.</p>
                </div>
                <div class="bg-palette-slate text-palette-mint rounded-xl p-5 border border-palette-teal/30">
                    <p class="text-label-sm text-palette-mint/80">Jum'at</p>
                    <p class="font-title-md text-title-md mt-1">Pramuka</p>
                    <p class="text-body-sm text-palette-mint/80 mt-2">Ikat pinggang hitam, sepatu hitam, kaos kaki polos
                        hitam, hasduk; baju putri tidak dimasukkan.</p>
                </div>
            </div>

            {{-- Detail Atribut, Kaos Kaki, Rambut & Kewajiban Umum --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-xl bg-palette-mint/70 border border-palette-teal/30 p-5 space-y-3">
                    <h3 class="font-title-md text-title-md text-palette-midnight">Atribut &amp; Kaos Kaki</h3>
                    <ul class="space-y-2 text-body-sm sm:text-body-md text-palette-midnight/90 list-disc list-inside">
                        <li>Atribut nasional: badge organisasi kesiswaan, merah putih, nama peserta didik, nama sekolah, dan
                            nama kabupaten.</li>
                        <li>Kaos kaki wajib dipakai selama di sekolah dengan panjang di atas mata kaki, bersih, tidak
                            berlubang, dan tanpa motif mencolok.</li>
                        <li>Kaos kaki yang tidak sesuai ketentuan dapat disita; pelanggaran berulang keesokan hari dikenakan
                            poin.</li>
                    </ul>
                </div>

                <div class="rounded-xl bg-palette-mint/70 border border-palette-teal/30 p-5 space-y-3">
                    <h3 class="font-title-md text-title-md text-palette-midnight">Rambut &amp; Penampilan</h3>
                    <ul class="space-y-2 text-body-sm sm:text-body-md text-palette-midnight/90 list-disc list-inside">
                        <li><strong>Putra:</strong> rambut pendek rapi aturan 5-2-1, tidak dicat, tidak gundul bergaris,
                            tidak panjang di atas/belakang; tanpa anting, tindik, tato, kalung, gelang, dan rantai saku.
                        </li>
                        <li><strong>Putri:</strong> rambut disisir rapi, tidak dicat/disambung, tindik telinga maksimal 1,
                            tidak mencukur alis, tanpa perhiasan atau make up berlebihan, serta dilarang memakai nail
                            art/cat kuku.</li>
                    </ul>
                </div>

                <div class="rounded-xl bg-palette-mint/70 border border-palette-teal/30 p-5 space-y-3 md:col-span-2">
                    <h3 class="font-title-md text-title-md text-palette-midnight">Kewajiban Umum Peserta Didik</h3>
                    <ul
                        class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-2 text-body-sm sm:text-body-md text-palette-midnight/90 list-disc list-inside">
                        <li>Menghormati Kepala Sekolah, Guru, Staf TU, dan Karyawan.</li>
                        <li>Menjaga kebersihan, keindahan, keamanan, dan kelancaran KBM.</li>
                        <li>Menumbuhkan rasa kekeluargaan sesama warga sekolah.</li>
                        <li>Penggunaan HP mengikuti guru pengajar sesuai SOP pembatasan gawai.</li>
                        <li>Wajib mengikuti kegiatan sekolah dan minimal 1 ekstrakurikuler.</li>
                        <li>Memelihara sarana prasarana, inventaris kelas, dan nama baik sekolah.</li>
                        <li>Mematuhi ketentuan turun dan mendorong motor di area parkir sekolah.</li>
                    </ul>
                </div>
            </div>
        </section>

        {{-- Section 3: Larangan, Hak & Ketentuan Lain --}}
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <div class="bg-[#e3f4ed] border border-palette-teal/30 rounded-xl p-6 sm:p-8 shadow-sm">
                <h2 class="font-headline-sm text-headline-sm text-palette-midnight mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-palette-midnight" aria-hidden="true">block</span>
                    IV. Larangan Peserta Didik
                </h2>
                <ol class="space-y-2.5 text-body-md text-palette-midnight/90 list-decimal list-inside leading-relaxed">
                    <li>Meninggalkan kelas atau sekolah tanpa izin.</li>
                    <li>Melakukan kegiatan yang bertentangan dengan norma hukum, agama, dan masyarakat.</li>
                    <li>Membawa barang di luar kebutuhan belajar dan alat komunikasi (kehilangan/kerusakan tanggung jawab
                        pribadi).</li>
                    <li>Mengendarai kendaraan bermotor ke sekolah tanpa SIM dan kelengkapan kendaraan.</li>
                    <li>Membawa, menggunakan, dan mengedarkan rokok, narkoba, minuman keras memabukkan, senjata tajam, serta
                        barang di luar kegiatan sekolah.</li>
                    <li>Melakukan intimidasi (fisik dan psikis), bullying, dan SARA.</li>
                    <li>Merusak sarana dan prasarana sekolah.</li>
                </ol>
            </div>

            <div
                class="bg-palette-midnight text-palette-mint rounded-xl p-6 sm:p-8 shadow-md border border-palette-slate flex flex-col justify-between gap-6">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-palette-mint mb-4 flex items-center gap-2">
                        <span class="material-symbols-outlined text-palette-mint" aria-hidden="true">verified_user</span>
                        V. Hak Peserta Didik
                    </h2>
                    <ol class="space-y-2.5 text-body-md text-palette-mint/90 list-decimal list-inside leading-relaxed">
                        <li>Presensi kehadiran peserta didik diatur dalam jurnal kelas.</li>
                        <li>Menggunakan sarana dan prasarana sekolah setelah mendapat izin sekolah (waka sarpras).</li>
                        <li>Mendapat perlakuan yang sama.</li>
                        <li>Mengikuti kegiatan sekolah.</li>
                        <li>Mendapatkan pelajaran agama sesuai yang dianutnya.</li>
                    </ol>
                </div>

                <div class="pt-5 border-t border-palette-teal/30">
                    <h3 class="font-title-md text-title-md text-palette-mint mb-2">VI. Lain-Lain</h3>
                    <p class="text-body-sm text-palette-mint/85 leading-relaxed">
                        Penerapan tata tertib disesuaikan dengan kondisi sekolah. Hal-hal lain yang belum tercantum akan
                        diatur kemudian. Tata tertib berlaku sejak tanggal ditetapkan (13 Juli 2026).
                    </p>
                </div>
            </div>
        </section>

        {{-- Section 4: Bentuk Pelanggaran & Tab Filter --}}
        <section id="pelanggaran" aria-labelledby="heading-pelanggaran"
            class="bg-[#e3f4ed] border border-palette-teal/30 rounded-xl overflow-hidden shadow-sm">
            <div
                class="p-6 sm:p-8 border-b border-palette-teal/20 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h2 id="heading-pelanggaran" class="font-headline-md text-headline-md text-palette-midnight">
                        Bentuk-Bentuk Pelanggaran &amp; Skor Sanksi
                    </h2>
                    <p class="text-body-sm text-palette-slate mt-1">
                        Pilih kategori untuk melihat rincian poin pelanggaran
                    </p>
                </div>

                {{-- Tab Buttons --}}
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Kategori Pelanggaran">
                    <button type="button" role="tab" aria-selected="true" data-tab="sikap"
                        class="tab-btn px-4 py-2 rounded-lg text-label-sm bg-palette-midnight text-palette-mint border border-palette-midnight transition-colors">
                        A. Sikap Perilaku
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-tab="kerajinan"
                        class="tab-btn px-4 py-2 rounded-lg text-label-sm bg-palette-mint text-palette-midnight border border-palette-teal/40 hover:bg-palette-teal/20 transition-colors">
                        B. Kerajinan
                    </button>
                    <button type="button" role="tab" aria-selected="false" data-tab="kerapian"
                        class="tab-btn px-4 py-2 rounded-lg text-label-sm bg-palette-mint text-palette-midnight border border-palette-teal/40 hover:bg-palette-teal/20 transition-colors">
                        C. Kerapian
                    </button>
                </div>
            </div>

            @php
                $sikapPerilaku = [
                    [1, 'Tidak membawa buku sesuai jadwal.', '10'],
                    [2, 'Membuat kegaduhan di kelas atau di sekolah.', '10'],
                    [3, 'Mencoret-coret atau mengotori dinding, pintu, meja, kursi, pagar sekolah.', '10'],
                    [4, 'Membawa atau bermain kartu remi dan domino di sekolah.', '10'],
                    [5, 'Memparkir sepeda/motor tidak pada tempatnya.', '10'],
                    [6, 'Bermain bola di koridor dan di dalam kelas.', '10'],
                    [7, 'Menyontek.', '10'],
                    [
                        8,
                        'Menerima tamu di sekolah selama KBM berlangsung kecuali orang tua/wali yang mendapat izin sekolah.',
                        '10',
                    ],
                    [9, 'Membuang sampah sembarangan / tidak pada tempatnya.', '10'],
                    [10, 'Meminjam uang kepada sesama siswa.', '10'],
                    [11, 'Berada atau bermain-main di tempat parkir kendaraan atau tempat terlarang lainnya.', '10'],
                    [12, 'Membawa barang yang tidak ada hubungannya dengan KBM.', '10'],
                    [
                        13,
                        'Berbicara kotor, mengumpat, bergunjing, menghina dan menyapa tidak sesuai norma pergaulan.',
                        '10',
                    ],
                    [14, 'Piket kelas tidak melaksanakan tugasnya.', '10'],
                    [15, 'Makan atau minum dalam kelas ketika KBM berlangsung.', '10'],
                    [16, 'Membeli makanan saat KBM berlangsung.', '10'],
                    [17, 'Memasuki atau menggunakan kamar mandi / WC guru/karyawan.', '10'],
                    [18, 'Berhias atau berdandan yang berlebihan.', '10'],
                    [19, 'Siswa laki-laki memakai gelang, kalung, atau anting-anting.', '10'],
                    [20, 'Siswa perempuan memakai perhiasan yang berlebihan.', '10'],
                    [21, 'Tidak memperhatikan panggilan bagi siswa yang melanggar tata tertib.', '10'],
                    [22, 'Melindungi teman yang bersalah.', '15'],
                    [23, 'Menghidupkan handphone waktu KBM (tergantung guru pengajar).', '20'],
                    [24, 'Berpacaran di sekolah.', '20'],
                    [25, 'Berperilaku jorok atau asusila baik di dalam maupun di luar sekolah.', '20'],
                    [26, 'Merayakan ulang tahun berlebihan.', '20'],
                    [27, 'Menyalahgunakan uang sekolah.', '25'],
                    [28, 'Membawa atau membunyikan petasan.', '30'],
                    [29, 'Membuat surat izin palsu.', '40'],
                    [30, 'Meloncat jendela dan pagar sekolah.', '40'],
                    [31, 'Merusak sarana dan prasarana sekolah.', '40'],
                    [32, 'Mengganggu atau mengacau kelas lain.', '40'],
                    [33, 'Melindungi teman yang bersalah.', '15'],
                    [
                        34,
                        'Pelanggaran penggunaan HP (Pelanggaran ke-1: simpan 2 hari [20]; ke-2: 1 minggu [40]; ke-3: 4 minggu [60]).',
                        '20-60',
                    ],
                    [35, 'Bertindak tidak sopan/melecehkan Kepala Sekolah, guru dan karyawan sekolah.', '50'],
                    [36, 'Mengancam/mengintimidasi teman sekelas / teman sekolah.', '75'],
                    [37, 'Mengancam/mengintimidasi Kepala Sekolah, guru dan karyawan.', '100'],
                    [
                        38,
                        'Membawa / merokok berseragam maupun tidak berseragam di lingkungan atau di luar sekolah.',
                        '100',
                    ],
                    [
                        39,
                        'Menyalahgunakan media sosial yang merugikan pihak lain yang berhubungan dengan sekolah.',
                        '100',
                    ],
                    [40, 'Berjudi dalam bentuk apapun di sekolah maupun di luar sekolah.', '150'],
                    [41, 'Membawa senjata tajam, senjata api dsb. di sekolah.', '150'],
                    [
                        42,
                        'Terlibat langsung maupun tidak langsung perkelahian/tawuran di sekolah, di luar sekolah atau antar sekolah.',
                        '200',
                    ],
                    [43, 'Mengikuti aliran/perkumpulan/geng terlarang/komunitas LGBT dan radikalisme.', '200'],
                    [44, 'Membawa, menggunakan atau mengedarkan miras dan narkoba.', '250'],
                    [
                        45,
                        'Membawa/membuat konten pornografi/pornoaksi atau menyebarkan selebaran yang menimbulkan keresahan.',
                        '250',
                    ],
                    [
                        46,
                        'Mencuri di sekolah/luar sekolah atau berurusan dengan pihak berwajib karena kejahatan.',
                        '250',
                    ],
                    [
                        47,
                        'Memalsukan stempel sekolah, edaran sekolah, buku rapor atau tanda tangan Kepala Sekolah, guru dan karyawan.',
                        '250',
                    ],
                    [
                        48,
                        'Terlibat tindakan kriminal, pemerasan, pemalakan serta mencemarkan nama baik sekolah.',
                        '250',
                    ],
                    [49, 'Terbukti hamil atau menghamili.', '250'],
                    [50, 'Terbukti menikah.', '250'],
                ];

                $kerajinan = [
                    [1, 'Datang terlambat.', '10'],
                    [2, 'Tidak mengikuti pelajaran tanpa izin.', '10'],
                    [3, 'Meninggalkan kelas tanpa izin.', '10'],
                    [4, 'Di kantin saat jam pelajaran.', '10'],
                    [5, 'Tidak mengikuti dan melaksanakan piket 7K.', '10'],
                    [6, 'Tidur di kelas saat pelajaran berlangsung.', '10'],
                    [7, 'Tidak membawa buku yang berkaitan dengan pelajaran.', '10'],
                    [8, 'Pulang sebelum waktunya tanpa izin dari sekolah.', '20'],
                    [9, 'Tidak masuk sekolah tanpa keterangan / membolos.', '20'],
                    [10, 'Tidak mengikuti upacara.', '20'],
                    [11, 'Tidak mengikuti kegiatan sekolah.', '20'],
                    [12, 'Tidak mengikuti kegiatan ekstrakurikuler.', '20'],
                ];

                $kerapian = [
                    [1, 'Tidak berseragam sesuai dengan ketentuan.', '10'],
                    [2, 'Tidak memasukkan baju, kecuali seragam batik.', '10'],
                    [3, 'Melipat lengan baju, baju tidak dikancingkan.', '10'],
                    [4, 'Seragam yang dicoret-coret.', '10'],
                    [5, 'Celana atau rok bawah tidak dikelim.', '10'],
                    [6, 'Celana atau rok sobek.', '10'],
                    [7, 'Tidak memakai kaos kaki.', '10'],
                    [8, 'Memakai kaos kaki tidak sesuai ketentuan (Senin-Selasa & Kamis putih, Jum\'at hitam).', '10'],
                    [9, 'Tidak memakai ikat pinggang.', '10'],
                    [10, 'Memakai ikat pinggang tidak sesuai ketentuan (hitam).', '10'],
                    [11, 'Seragam atribut tidak lengkap.', '10'],
                    [12, 'Tidak memakai sepatu hitam (selain hari Rabu dan jam olahraga).', '10'],
                    [13, 'Berambut panjang terurai (peserta didik putri).', '10'],
                    [14, 'Berambut gondrong dan tidak rapi bagi laki-laki.', '10'],
                    [15, 'Rambut disemir atau dicat.', '10'],
                    [16, 'Berada di luar kelas pada saat KBM.', '10'],
                    [17, 'Masuk kelas lain tanpa izin guru.', '10'],
                    [18, 'Tidak memakai kerudung seragam/segi empat (kecuali saat materi olahraga).', '10'],
                    [
                        19,
                        'Memakai makeup berlebihan (blush on, maskara, eyeliner, lipstik, pensil alis, cushion).',
                        '10',
                    ],
                    [20, 'Memakai nail art atau mewarnai kuku.', '10'],
                    [21, 'Memakai sandal di area sekolah selama jam KBM (disita dan tidak dikembalikan).', '10'],
                ];
            @endphp

            {{-- Panel Tab A: Sikap Perilaku --}}
            <div id="panel-sikap" role="tabpanel" class="tab-panel overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-palette-midnight text-palette-mint text-label-sm uppercase">
                            <th class="py-3.5 px-4 sm:px-6 w-14">No</th>
                            <th class="py-3.5 px-4 sm:px-6">Bentuk Pelanggaran</th>
                            <th class="py-3.5 px-4 sm:px-6 w-28 text-center">Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-palette-teal/20 text-body-md text-palette-midnight">
                        @foreach ($sikapPerilaku as [$no, $bentuk, $skor])
                            <tr class="hover:bg-palette-teal/15 transition-colors">
                                <td class="py-3 px-4 sm:px-6 font-medium text-palette-slate">{{ $no }}</td>
                                <td class="py-3 px-4 sm:px-6">{{ $bentuk }}</td>
                                <td class="py-3 px-4 sm:px-6 text-center">
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded bg-palette-slate text-palette-mint text-label-sm font-semibold">
                                        {{ $skor }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Panel Tab B: Kerajinan --}}
            <div id="panel-kerajinan" role="tabpanel" class="tab-panel hidden overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-palette-midnight text-palette-mint text-label-sm uppercase">
                            <th class="py-3.5 px-4 sm:px-6 w-14">No</th>
                            <th class="py-3.5 px-4 sm:px-6">Bentuk Pelanggaran</th>
                            <th class="py-3.5 px-4 sm:px-6 w-28 text-center">Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-palette-teal/20 text-body-md text-palette-midnight">
                        @foreach ($kerajinan as [$no, $bentuk, $skor])
                            <tr class="hover:bg-palette-teal/15 transition-colors">
                                <td class="py-3 px-4 sm:px-6 font-medium text-palette-slate">{{ $no }}</td>
                                <td class="py-3 px-4 sm:px-6">{{ $bentuk }}</td>
                                <td class="py-3 px-4 sm:px-6 text-center">
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded bg-palette-slate text-palette-mint text-label-sm font-semibold">
                                        {{ $skor }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Panel Tab C: Kerapian --}}
            <div id="panel-kerapian" role="tabpanel" class="tab-panel hidden overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-palette-midnight text-palette-mint text-label-sm uppercase">
                            <th class="py-3.5 px-4 sm:px-6 w-14">No</th>
                            <th class="py-3.5 px-4 sm:px-6">Bentuk Pelanggaran</th>
                            <th class="py-3.5 px-4 sm:px-6 w-28 text-center">Skor</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-palette-teal/20 text-body-md text-palette-midnight">
                        @foreach ($kerapian as [$no, $bentuk, $skor])
                            <tr class="hover:bg-palette-teal/15 transition-colors">
                                <td class="py-3 px-4 sm:px-6 font-medium text-palette-slate">{{ $no }}</td>
                                <td class="py-3 px-4 sm:px-6">{{ $bentuk }}</td>
                                <td class="py-3 px-4 sm:px-6 text-center">
                                    <span
                                        class="inline-block px-2.5 py-0.5 rounded bg-palette-slate text-palette-mint text-label-sm font-semibold">
                                        {{ $skor }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 sm:px-6 bg-palette-mint/70 border-t border-palette-teal/20 text-body-sm text-palette-slate">
                Pemberian skor sanksi disesuaikan dengan kondisi sekolah. Hal lain yang belum tercantum dapat ditambahkan
                sesuai kondisi sekolah.
            </div>
        </section>

        {{-- Section 5: Fase Penanganan & Penghargaan --}}
        <section id="penghargaan" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- D. Fase / Tahapan Penanganan --}}
            <div class="lg:col-span-6 bg-[#e3f4ed] border border-palette-teal/30 rounded-xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-palette-teal/20">
                    <h2 class="font-headline-sm text-headline-sm text-palette-midnight">
                        D. Fase / Tahapan Penanganan
                    </h2>
                    <p class="text-body-sm text-palette-slate mt-1">Tindak lanjut berdasarkan rentang skor pelanggaran</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-palette-midnight text-palette-mint text-label-sm">
                                <th class="py-3 px-4">Kategori</th>
                                <th class="py-3 px-4">Skor</th>
                                <th class="py-3 px-4">Tindak Lanjut</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-palette-teal/20 text-body-sm text-palette-midnight">
                            <tr>
                                <td class="py-3 px-4 font-semibold" rowspan="3">Ringan</td>
                                <td class="py-3 px-4">10 - 35</td>
                                <td class="py-3 px-4">Peringatan ke I (Petugas Ketertiban)</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4">36 - 55</td>
                                <td class="py-3 px-4">Peringatan ke II (Koord. Ketertiban)</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4">56 - 75</td>
                                <td class="py-3 px-4">Panggilan Orang Tua ke I (Wali Kelas)</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold" rowspan="3">Sedang</td>
                                <td class="py-3 px-4">76 - 95</td>
                                <td class="py-3 px-4">Panggilan Orang Tua ke II (Guru BK)</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4">96 - 150</td>
                                <td class="py-3 px-4">Panggilan Orang Tua ke III (Koord. BK)</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4">151 - 249</td>
                                <td class="py-3 px-4">Skorsing (Wakasek Kepeserta didik)</td>
                            </tr>
                            <tr>
                                <td class="py-3 px-4 font-semibold">Berat</td>
                                <td class="py-3 px-4">250 ke atas</td>
                                <td class="py-3 px-4">Dikembalikan ke orang tua (Kepala Sekolah)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div
                    class="p-5 bg-palette-mint/70 border-t border-palette-teal/20 text-body-sm text-palette-midnight/90 space-y-2">
                    <p><strong>Poin 151 - 249 (Skorsing):</strong> surat pernyataan bermaterai Rp 10.000, wajib lapor
                        hadir/pulang 1 bulan penuh (kecuali sakit ber-SK dokter), dan mengikuti kegiatan sekolah atas
                        perintah wakasek.</p>
                    <p><strong>Poin 250+:</strong> surat pernyataan bermaterai Rp 10.000, dikembalikan ke orang tua,
                        mengikuti kebijakan Kepala Sekolah berdasarkan masukan Guru, Wali Kelas, Koord. BK, dan Wakasek.</p>
                </div>
            </div>

            {{-- E. Penghargaan --}}
            <div
                class="lg:col-span-6 bg-palette-midnight text-palette-mint rounded-xl overflow-hidden shadow-md border border-palette-slate">
                <div class="p-6 border-b border-palette-teal/30">
                    <h2 class="font-headline-sm text-headline-sm text-palette-mint">
                        E. Penghargaan (Pengurangan Poin)
                    </h2>
                    <p class="text-body-sm text-palette-mint/80 mt-1">
                        Berlaku bagi peserta didik yang sudah mencapai poin pelanggaran di atas 75
                    </p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-palette-slate text-palette-mint text-label-sm">
                                <th class="py-3 px-4">Kriteria</th>
                                <th class="py-3 px-4 w-20 text-center">Poin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-palette-teal/25 text-body-sm text-palette-mint/95">
                            <tr>
                                <td class="py-2.5 px-4">Kejuaraan Tingkat Nasional</td>
                                <td class="py-2.5 px-4 text-center font-semibold">100</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Kejuaraan Tingkat Provinsi</td>
                                <td class="py-2.5 px-4 text-center font-semibold">75</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Kejuaraan Tingkat Kota/Kabupaten</td>
                                <td class="py-2.5 px-4 text-center font-semibold">50</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Kejuaraan Tingkat Kecamatan</td>
                                <td class="py-2.5 px-4 text-center font-semibold">25</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Mengikuti lomba sebagai peserta (tidak juara)</td>
                                <td class="py-2.5 px-4 text-center font-semibold">10</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Mengikuti pelatihan LDKMS</td>
                                <td class="py-2.5 px-4 text-center font-semibold">15</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Diangkat menjadi Ketua OSIS</td>
                                <td class="py-2.5 px-4 text-center font-semibold">25</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Diangkat menjadi Pengurus OSIS</td>
                                <td class="py-2.5 px-4 text-center font-semibold">20</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Tidak pernah alpa (bagi yang punya catatan pelanggaran)</td>
                                <td class="py-2.5 px-4 text-center font-semibold">25</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Tidak pernah terlambat 1 bulan berturut-turut</td>
                                <td class="py-2.5 px-4 text-center font-semibold">15</td>
                            </tr>
                            <tr>
                                <td class="py-2.5 px-4">Menunjukkan catatan pelajaran lengkap tepat waktu</td>
                                <td class="py-2.5 px-4 text-center font-semibold">30</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </div>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const target = btn.dataset.tab;
                document.querySelectorAll('.tab-btn').forEach(b => {
                    const active = b.dataset.tab === target;
                    b.setAttribute('aria-selected', active ? 'true' : 'false');
                    b.classList.toggle('bg-palette-midnight', active);
                    b.classList.toggle('text-palette-mint', active);
                    b.classList.toggle('border-palette-midnight', active);
                    b.classList.toggle('bg-palette-mint', !active);
                    b.classList.toggle('text-palette-midnight', !active);
                    b.classList.toggle('border-palette-teal/40', !active);
                });
                document.querySelectorAll('.tab-panel').forEach(panel => {
                    panel.classList.toggle('hidden', panel.id !== `panel-${target}`);
                });
            });
        });
    </script>
@endpush
