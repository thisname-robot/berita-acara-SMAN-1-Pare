@extends('layouts.app')

@section('title', 'Layanan SMAN 1 Pare — Warta & Kabar Sekolah')

@section('content')
    <div class="w-full">
        <!-- Hero / Maklumat Pelayanan -->
        <section class="bg-palette-midnight text-palette-mint border-b border-palette-slate/60" x-data="{ zoomOpen: false }">
            <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-12 py-12 lg:py-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                    <div class="lg:col-span-8 space-y-5">
                        <span
                            class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-palette-slate/70 border border-palette-teal/40 text-label-sm text-palette-mint">
                            <span class="material-symbols-outlined text-base text-palette-teal">verified</span>
                            Standar Pelayanan Publik
                        </span>

                        <h1 class="font-display-hero text-display-hero-mobile lg:text-display-hero text-palette-mint">
                            Layanan SMAN 1 Pare
                        </h1>

                        <blockquote
                            class="border-l-4 border-palette-teal pl-5 py-1 text-body-md lg:text-body-lg text-palette-mint/90 leading-relaxed">
                            Maklumat pelayanan ini merupakan bentuk komitmen tegas kami dalam memberikan pelayanan yang
                            transparan, profesional, dan berorientasi pada kepuasan masyarakat. Di dalam dokumen ini, kami
                            menyatakan kesanggupan untuk menyelenggarakan pelayanan sesuai dengan standar operasional yang
                            telah ditetapkan secara konsisten. Kami juga membuka ruang seluas-luasnya bagi masyarakat untuk
                            menyampaikan pengaduan, saran, maupun kritik yang membangun demi perbaikan mutu layanan ke
                            depan. Apabila pelayanan yang kami berikan tidak sesuai dengan janji yang telah dituangkan,
                            kami siap menerima sanksi serta melakukan evaluasi secara menyeluruh. Mari bersama-sama
                            mengawal penyelenggaraan pelayanan publik yang bersih, akuntabel, dan tepercaya demi kemajuan
                            bersama.
                        </blockquote>

                        <!-- Bagikan Halaman -->
                        <div class="pt-2 flex flex-wrap items-center gap-2 text-body-sm" x-data="{ copied: false }">
                            <span class="text-palette-mint/70 font-medium mr-1">Bagikan:</span>
                            <a href="https://wa.me/?text={{ urlencode('Layanan SMAN 1 Pare - ' . url()->current()) }}"
                                target="_blank" rel="noopener noreferrer"
                                class="px-3.5 py-2 rounded-lg bg-surface-container-low border border-palette-teal/40 text-palette-mint hover:bg-palette-slate transition-colors">
                                WhatsApp
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode('Layanan SMAN 1 Pare') }}"
                                target="_blank" rel="noopener noreferrer"
                                class="px-3.5 py-2 rounded-lg bg-surface-container-low border border-palette-teal/40 text-palette-mint hover:bg-palette-slate transition-colors">
                                X / Twitter
                            </a>
                            <button type="button"
                                @click="navigator.clipboard?.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)"
                                class="px-3.5 py-2 rounded-lg bg-palette-teal text-on-primary font-semibold hover:bg-palette-mint transition-colors">
                                <span x-show="!copied">Salin Tautan</span>
                                <span x-show="copied" style="display: none;">Tautan Tersalin</span>
                            </button>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Dokumen Maklumat & Pilar Komitmen -->
                    <aside class="lg:col-span-4 space-y-5">
                        <!-- Kartu Gambar Maklumat Pelayanan -->
                        <figure class="rounded-xl bg-surface-container-low border border-palette-teal/35 overflow-hidden">
                            <button type="button" @click="zoomOpen = true"
                                class="group relative block w-full text-left focus:outline-none">
                                <img src="{{ asset('assets/maklumat-1024x768.jpeg') }}"
                                    alt="Dokumen Resmi Maklumat Pelayanan SMA Negeri 1 Pare" width="1024" height="768"
                                    loading="lazy"
                                    class="w-full aspect-[4/3] object-cover bg-white transition-transform duration-300 group-hover:scale-[1.02]">
                                <span
                                    class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-lg bg-palette-midnight/90 border border-palette-teal/50 px-3 py-1.5 text-xs font-medium text-palette-mint">
                                    <span class="material-symbols-outlined text-sm text-palette-teal">zoom_in</span>
                                    Perbesar
                                </span>
                            </button>
                            <figcaption class="px-4 py-3 text-xs text-palette-mint/80 border-t border-palette-teal/20">
                                Maklumat Pelayanan SMAN 1 Pare — Ditetapkan di Kediri, 2 Januari 2026.
                            </figcaption>
                        </figure>

                        <!-- Pilar Komitmen -->
                        <div class="rounded-xl bg-surface-container-low border border-palette-teal/35 p-6 space-y-4">
                            <h2 class="font-title-md text-label-sm uppercase tracking-wider text-palette-teal">
                                Pilar Komitmen
                            </h2>
                            <ul class="space-y-3.5 text-body-sm text-palette-mint/95">
                                <li class="flex gap-3">
                                    <span class="font-display font-bold text-palette-teal">01.</span>
                                    <span>Transparan &amp; sesuai standar operasional prosedur (SOP).</span>
                                </li>
                                <li class="flex gap-3">
                                    <span class="font-display font-bold text-palette-teal">02.</span>
                                    <span>Terbuka untuk pengaduan, saran, dan kritik masyarakat.</span>
                                </li>
                                <li class="flex gap-3">
                                    <span class="font-display font-bold text-palette-teal">03.</span>
                                    <span>Evaluasi menyeluruh &amp; akuntabilitas kinerja layanan.</span>
                                </li>
                            </ul>
                        </div>
                    </aside>
                </div>
            </div>

            <!-- Modal Lightbox Maklumat -->
            <div x-show="zoomOpen" x-transition.opacity @keydown.escape.window="zoomOpen = false"
                @click.self="zoomOpen = false" style="display: none;"
                class="fixed inset-0 z-50 bg-palette-midnight/90 backdrop-blur-sm p-4 sm:p-8 flex items-center justify-center"
                role="dialog" aria-modal="true" aria-label="Pratinjau Maklumat Pelayanan">
                <div
                    class="relative max-w-4xl w-full rounded-xl bg-surface-container-low border border-palette-teal/40 p-3 sm:p-4">
                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-palette-teal/20">
                        <p class="text-sm font-semibold text-palette-mint">Maklumat Pelayanan SMA Negeri 1 Pare</p>
                        <button type="button" @click="zoomOpen = false"
                            class="rounded-lg bg-palette-slate px-3 py-1.5 text-xs font-medium text-palette-mint hover:bg-palette-teal hover:text-on-primary transition-colors">
                            Tutup
                        </button>
                    </div>
                    <img src="{{ asset('assets/maklumat-1024x768.jpeg') }}"
                        alt="Dokumen Resmi Maklumat Pelayanan SMA Negeri 1 Pare"
                        class="w-full max-h-[78vh] object-contain rounded-lg bg-white">
                </div>
            </div>
        </section>

        <!-- Layanan Utama -->
        <section id="layanan-utama" class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-12 py-12 lg:py-16">
            <div class="mb-7">
                <h2 class="font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-palette-midnight">
                    Layanan Utama
                </h2>
                <p class="mt-1 text-body-md text-palette-slate">
                    Akses langsung dokumen alur, survei, dan administrasi layanan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ url('/bagan-alur-pelayanan') }}"
                    class="group rounded-xl bg-palette-midnight text-palette-mint border border-palette-slate p-6 hover:border-palette-teal transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <span class="material-symbols-outlined text-2xl text-palette-teal">account_tree</span>
                        <span
                            class="material-symbols-outlined text-palette-mint/70 group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-palette-mint">Bagan Alur Pelayanan</h3>
                    <p class="mt-2 text-body-sm text-palette-mint/80">
                        Panduan tahapan, persyaratan, dan estimasi waktu penyelesaian layanan sekolah.
                    </p>
                </a>

                <a href="{{ url('/survey-kepuasan-masyarakat') }}"
                    class="group rounded-xl bg-palette-midnight text-palette-mint border border-palette-slate p-6 hover:border-palette-teal transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <span class="material-symbols-outlined text-2xl text-palette-teal">poll</span>
                        <span
                            class="material-symbols-outlined text-palette-mint/70 group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-palette-mint">Survey Kepuasan Masyarakat</h3>
                    <p class="mt-2 text-body-sm text-palette-mint/80">
                        Penilaian kualitas layanan oleh siswa, wali murid, dan masyarakat sebagai dasar evaluasi.
                    </p>
                </a>

                <a href="{{ url('/simpel') }}"
                    class="group rounded-xl bg-palette-midnight text-palette-mint border border-palette-slate p-6 hover:border-palette-teal transition-colors">
                    <div class="flex items-center justify-between mb-4">
                        <span class="material-symbols-outlined text-2xl text-palette-teal">hub</span>
                        <span
                            class="material-symbols-outlined text-palette-mint/70 group-hover:translate-x-1 transition-transform">arrow_forward</span>
                    </div>
                    <h3 class="font-headline-sm text-headline-sm text-palette-mint">Simpel</h3>
                    <p class="mt-2 text-body-sm text-palette-mint/80">
                        Kanal layanan terpadu untuk mempermudah pengajuan informasi dan administrasi.
                    </p>
                </a>
            </div>
        </section>

        <!-- Sistem Akademik & Fasilitas Penunjang -->
        <section id="sistem-akademik" class="bg-palette-slate/15 border-y border-palette-slate/20">
            <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-12 py-12 lg:py-14">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <div class="lg:col-span-6">
                        <h2 class="font-headline-md text-headline-md text-palette-midnight mb-4">
                            Sistem Informasi &amp; Akademik
                        </h2>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @foreach ($academicSystems as $label => $item)
                                @php
                                    $url = $item['url'] ?? '#';
                                    $isExternal =
                                        !empty($item['external']) &&
                                        \Illuminate\Support\Str::startsWith($url, ['http://', 'https://']);
                                @endphp
                                <a href="{{ $url }}"
                                    @if ($isExternal) target="_blank" rel="noopener noreferrer" @endif
                                    class="group flex items-center justify-between gap-2 rounded-lg bg-palette-midnight text-palette-mint border border-palette-slate px-4 py-3 text-label-md hover:bg-palette-slate transition-colors">
                                    <span>{{ $label }}</span>
                                    @if ($isExternal)
                                        <span
                                            class="material-symbols-outlined text-base text-palette-teal group-hover:translate-x-0.5 transition-transform">
                                            open_in_new
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="lg:col-span-6">
                        <h2 class="font-headline-md text-headline-md text-palette-midnight mb-4">
                            Fasilitas Pendukung
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach (['Koperasi Siswa', 'Laboratorium Biologi', 'Laboratorium Kimia', 'Laboratorium Komputer', 'Laboratorium Multimedia'] as $facility)
                                <a href="{{ url('/fasilitas/' . \Illuminate\Support\Str::slug($facility)) }}"
                                    class="rounded-lg bg-palette-midnight text-palette-mint border border-palette-slate px-4 py-3 text-label-md hover:bg-palette-slate transition-colors">
                                    {{ $facility }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kanal Pengaduan & Saran -->
        <section id="pengaduan" class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-12 py-12 lg:py-16">
            <div class="rounded-2xl bg-palette-midnight text-palette-mint border border-palette-slate p-6 sm:p-8 lg:p-10">
                <div class="max-w-2xl mb-6">
                    <h2 class="font-headline-md text-headline-md text-palette-mint">Pengaduan, Saran &amp; Kritik</h2>
                    <p class="mt-1 text-body-sm text-palette-mint/80">
                        Sampaikan masukan Anda secara objektif untuk membantu peningkatan kualitas pelayanan SMAN 1 Pare.
                    </p>
                </div>

                @if (session('status'))
                    <div role="status"
                        class="mb-5 rounded-lg bg-palette-mint text-palette-midnight px-4 py-3 text-body-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <form action="{{ Route::has('layanan.feedback.store') ? route('layanan.feedback.store') : '#' }}"
                    method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @csrf
                    <div>
                        <label for="sender_name" class="block text-label-md text-palette-mint mb-1.5">Nama Lengkap</label>
                        <input id="sender_name" name="name" type="text" required
                            class="w-full min-h-[44px] px-3.5 rounded-lg bg-surface-container-low border border-palette-teal/40 text-palette-mint placeholder:text-palette-mint/40 focus:border-palette-mint focus:outline-none">
                    </div>
                    <div>
                        <label for="sender_contact" class="block text-label-md text-palette-mint mb-1.5">Email / No.
                            WhatsApp</label>
                        <input id="sender_contact" name="contact" type="text" required
                            class="w-full min-h-[44px] px-3.5 rounded-lg bg-surface-container-low border border-palette-teal/40 text-palette-mint placeholder:text-palette-mint/40 focus:border-palette-mint focus:outline-none">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="message" class="block text-label-md text-palette-mint mb-1.5">Isi Pengaduan /
                            Saran</label>
                        <textarea id="message" name="message" rows="4" required
                            class="w-full p-3.5 rounded-lg bg-surface-container-low border border-palette-teal/40 text-palette-mint placeholder:text-palette-mint/40 focus:border-palette-mint focus:outline-none"></textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit"
                            class="min-h-[44px] px-6 py-2.5 rounded-lg bg-palette-teal text-on-primary text-label-md font-semibold hover:bg-palette-mint transition-colors">
                            Kirim Masukan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
