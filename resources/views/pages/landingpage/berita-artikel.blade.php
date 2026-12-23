@extends('layouts.app')

@section('title', 'Warta & Kabar Sekolah - SMAN 1 Pare')

@section('content')
    @php
        // Pengaturan ukuran & autoplay carousel (mudah diubah)
        $carouselConfig = [
            'max_width_class' => 'max-w-7xl', // Contoh: max-w-5xl, max-w-6xl, max-w-7xl, max-w-full
            'height_class' => 'h-64 sm:h-80 lg:h-[460px]', // Contoh: h-72 lg:h-[380px] atau lg:h-[540px]
            'autoplay_ms' => 6000,
        ];

        // Daftar slide foto dari folder public/ (ubah path/route sesuai kebutuhan)
        $carouselSlides = [
            [
                'title' => 'Profil SMAN 1 Pare',
                'description' => 'SMA Negeri 1 Pare (SMANSA) adalah sekolah menengah atas negeri di Pare, Kabupaten Kediri, Jawa Timur,
                    yang menyelenggarakan pendidikan akademik, kegiatan kesiswaan, serta layanan informasi publik bagi siswa,
                    orang tua, dan masyarakat. Sekolah ini juga memiliki komitmen pelayanan publik yang transparan, profesional,
                    dan terbuka terhadap masukan melalui Maklumat Pelayanan',
                'image' => 'assets/foto/WhatsApp-Image-2026-07-30-at-07.44.00-1.jpeg',
                'url' => \Illuminate\Support\Facades\Route::has('profil') ? route('profil') : url('/profil'),
                'cta_label' => 'Buka Halaman Profil',
            ],
            [
                'title' => 'Visi & Misi SMAN 1 Pare',
                'image' => 'assets/foto/IMG-20230315-WA00192-1024x694.jpg',
                'url' => \Illuminate\Support\Facades\Route::has('profil.visi-misi')
                    ? route('profil.visi-misi')
                    : url('/profil/visi-misi'),
                'cta_label' => 'Buka Visi & Misi',
            ],
            [
                'title' => 'Akademik SMAN 1 Pare',
                'image' => 'assets/foto',
                'url' => \Illuminate\Support\Facades\Route::has('akademik.index')
                    ? route('akademik.index')
                    : url('/akademik'),
                'cta_label' => 'Buka Halaman Akademik',
            ],
            [
                'title' => 'Pelayanan SMAN 1 Pare',
                'image' => 'assets/foto/WhatsApp-Image-2026-06-02-at-07.54.10.jpeg',
                'url' => \Illuminate\Support\Facades\Route::has('layanan.index')
                    ? route('layanan.index')
                    : url('/layanan-sman-1-pare'),
                'cta_label' => 'Buka Halaman Pelayanan',
            ],
        ];
    @endphp

    <div class="flex flex-col w-full">
        <!-- ============ TOP CONTEXT HEADER & FILTER ============ -->
        <section class="w-full bg-surface-container-low py-space-lg">
            <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter flex flex-col gap-space-md">
                <nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant"
                    aria-label="Breadcrumb">
                    <a class="hover:text-on-surface transition-colors" href="{{ route('home') }}">Beranda</a>
                    <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                    <span class="text-on-surface">Warta &amp; Publikasi</span>
                </nav>

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
                    <div class="max-w-3xl flex flex-col gap-space-xs">
                        <span
                            class="font-label-sm text-label-sm text-secondary tracking-wider uppercase font-semibold">Kanal
                            Informasi Terpadu</span>
                        <h1
                            class="font-headline-lg-mobile lg:font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight">
                            Warta &amp; Kabar Sekolah SMAN 1 Pare
                        </h1>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                            Pusat rilis pers resmi, jurnalistik siswa, surat edaran akademik, serta arsip dokumentasi
                            pencapaian insan civitas akademika SMAN 1 Pare.
                        </p>
                    </div>
                    <div
                        class="shrink-0 flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-sm rounded-lg shadow-sm self-start md:self-auto">
                        <span class="material-symbols-outlined text-[18px] text-secondary">calendar_today</span>
                        <span class="font-label-md text-label-md text-on-surface">T.A. 2026/2027 (Semester Ganjil)</span>
                    </div>
                </div>

                <!-- Form Pencarian & Filter Kategori -->
                <form action="{{ route('home') }}" method="GET"
                    class="mt-space-sm p-space-sm bg-surface-container-lowest rounded-xl shadow-sm flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm">
                    <div
                        class="flex-1 w-full flex items-center gap-space-sm px-space-md py-2 bg-surface-container-low rounded-lg">
                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant">search</span>
                        <input name="q" value="{{ request('q') }}"
                            class="w-full bg-transparent font-body-md text-body-md text-on-surface placeholder:text-outline focus:outline-none"
                            placeholder="Cari topik, nama kegiatan, atau pengumuman..." type="text" />
                    </div>
                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-space-sm w-full sm:w-auto">
                        <div class="relative w-full sm:w-64">
                            <select name="kategori"
                                class="w-full appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md px-space-md py-2.5 rounded-lg pr-9 focus:outline-none cursor-pointer">
                                <option value="all">Semua Kategori Warta</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->slug }}" @selected(request('kategori') === $cat->slug)>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            <span
                                class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">expand_more</span>
                        </div>
                        <button type="submit"
                            class="shrink-0 bg-primary text-on-primary font-label-md text-label-md px-space-lg py-2.5 rounded-lg hover:bg-surface-container-highest hover:text-on-surface transition-colors flex items-center justify-center gap-space-xs cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">filter_list</span>
                            <span>Terapkan</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- ============ CAROUSEL FOTO HALAMAN UTAMA ============ -->
        @if (!empty($carouselSlides))
            <section class="w-full bg-surface-container-low pb-space-xl" aria-label="Galeri Sorotan Sekolah">
                <div class="{{ $carouselConfig['max_width_class'] }} mx-auto px-gutter-mobile lg:px-gutter">
                    <div id="event-carousel" data-total="{{ count($carouselSlides) }}"
                        data-autoplay="{{ $carouselConfig['autoplay_ms'] }}" tabindex="0"
                        class="relative rounded-xl overflow-hidden bg-palette-midnight shadow-md focus:outline-none focus:ring-2 focus:ring-primary">

                        <!-- Track Foto Penuh -->
                        <div id="event-carousel-track" class="flex transition-transform duration-500 ease-out"
                            style="transform: translateX(0%);">
                            @foreach ($carouselSlides as $slide)
                                @php
                                    $rawPath = ltrim($slide['image'], '/');
                                    $imgSrc = \Illuminate\Support\Str::startsWith($slide['image'], [
                                        'http://',
                                        'https://',
                                    ])
                                        ? $slide['image']
                                        : asset($rawPath);
                                    $description = $slide['description'] ?? '';
                                @endphp

                                <div
                                    class="relative w-full shrink-0 {{ $carouselConfig['height_class'] }} bg-surface-container-lowest">
                                    <img src="{{ $imgSrc }}" alt="{{ $slide['title'] }}"
                                        loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                        onerror="this.style.display='none'; this.nextElementSibling?.classList.remove('hidden');"
                                        class="w-full h-full object-cover object-center" />
                                    <div
                                        class="hidden w-full h-full flex flex-col items-center justify-center gap-2 text-palette-mint/70 bg-surface-container-low">
                                        <span class="material-symbols-outlined text-[42px] text-palette-teal">image</span>
                                        <span class="font-label-sm">{{ $slide['title'] }}</span>
                                    </div>

                                    <!-- Gradasi bawah agar judul, deskripsi, dan tombol tetap kontras -->
                                    <div
                                        class="pointer-events-none absolute inset-x-0 bottom-0 h-56 sm:h-64 bg-gradient-to-t from-palette-midnight/95 via-palette-midnight/60 to-transparent">
                                    </div>

                                    <!-- Judul, Deskripsi & Tombol Navigasi -->
                                    <div
                                        class="absolute bottom-5 left-5 right-5 sm:bottom-7 sm:left-8 sm:right-28 flex flex-col gap-3 max-w-2xl">
                                        <div class="space-y-1">
                                            <h2
                                                class="font-headline-sm sm:font-headline-md text-headline-sm sm:text-headline-md text-palette-mint drop-shadow-xs">
                                                {{ $slide['title'] }}
                                            </h2>
                                            @if ($description !== '')
                                                <p class="font-body-sm sm:text-body-md text-palette-mint/90 line-clamp-2">
                                                    {{ $description }}
                                                </p>
                                            @endif
                                        </div>

                                        <div>
                                            <a href="{{ $slide['url'] }}"
                                                class="inline-flex items-center gap-2 bg-palette-midnight/90 text-palette-mint border border-palette-mint/35 font-label-md text-label-md px-5 py-2.5 rounded-lg backdrop-blur-sm hover:bg-primary hover:text-on-primary hover:border-primary transition-colors">
                                                <span>{{ $slide['cta_label'] }}</span>
                                                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Tombol Prev / Next -->
                        @if (count($carouselSlides) > 1)
                            <button type="button" id="carousel-prev" aria-label="Foto sebelumnya"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-palette-midnight/80 text-palette-mint border border-outline/40 flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[20px]">chevron_left</span>
                            </button>
                            <button type="button" id="carousel-next" aria-label="Foto berikutnya"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-palette-midnight/80 text-palette-mint border border-outline/40 flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[20px]">chevron_right</span>
                            </button>

                            <!-- Indikator Dots -->
                            <div class="hidden sm:flex absolute bottom-7 right-8 items-center gap-2" role="tablist"
                                aria-label="Pilih foto carousel">
                                @foreach ($carouselSlides as $i => $slide)
                                    <button type="button" data-carousel-dot="{{ $i }}"
                                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
                                        class="h-2.5 rounded-full transition-all cursor-pointer {{ $i === 0 ? 'w-7 bg-tertiary' : 'w-2.5 bg-palette-mint/50 hover:bg-palette-mint/80' }}"
                                        aria-label="Foto {{ $i + 1 }}: {{ $slide['title'] }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        <!-- ============ MAIN CONTAINER ============ -->
        <div
            class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter w-full py-space-lg lg:py-space-xl flex flex-col gap-space-lg lg:gap-space-xl">

            <!-- 1. Featured Lead Story (Headline dari Database) -->
            @if ($headlineArticle)
                <section class="w-full">
                    <div class="flex flex-wrap items-center justify-between gap-space-xs mb-space-md">
                        <div class="flex items-center gap-space-sm">
                            <span class="w-2.5 h-2.5 rounded-full bg-error animate-pulse"></span>
                            <span
                                class="font-label-sm text-label-sm text-on-surface tracking-wider uppercase font-semibold">Sorotan
                                Utama Humas</span>
                        </div>
                        <span class="font-code-inline text-code-inline text-on-surface-variant">
                            RILIS PERS
                            #SMANSA-{{ $headlineArticle->published_at?->format('Y') }}-{{ str_pad($headlineArticle->id, 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <article
                        class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 group transition-shadow duration-200 hover:shadow-md">
                        <div
                            class="lg:col-span-7 relative min-h-[220px] sm:min-h-[320px] lg:min-h-[460px] bg-surface-container-high overflow-hidden">
                            <div class="w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                                role="img" aria-label="{{ $headlineArticle->title }}"
                                style="background-image: url('{{ $headlineArticle->thumbnail_url }}');"></div>
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent lg:hidden">
                            </div>
                            <div
                                class="absolute bottom-3 left-3 bg-surface-container-lowest/95 backdrop-blur-sm px-space-md py-1.5 rounded text-on-surface font-label-sm text-label-sm shadow-sm flex items-center gap-space-xs">
                                <span class="material-symbols-outlined text-[16px] text-secondary">photo_camera</span>
                                <span>{{ $headlineArticle->category->name ?? 'Warta Sekolah' }}</span>
                            </div>
                        </div>

                        <div
                            class="lg:col-span-5 p-space-lg lg:p-space-xl flex flex-col justify-between bg-surface-container-lowest">
                            <div class="flex flex-col gap-space-md">
                                <div class="flex flex-wrap items-center gap-space-sm">
                                    <span
                                        class="px-space-md py-1 rounded-full font-label-sm text-label-sm font-semibold text-white"
                                        style="background-color: {{ $headlineArticle->category->color_code ?? '#0055A5' }}">
                                        {{ $headlineArticle->category->name ?? 'Umum' }}
                                    </span>
                                    <span
                                        class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">schedule</span>
                                        {{ $headlineArticle->published_at?->translatedFormat('d F Y') }}
                                    </span>
                                    <span
                                        class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[16px]">timer</span>
                                        {{ $headlineArticle->read_time }}
                                    </span>
                                </div>
                                <h2 class="font-headline-md text-headline-md text-on-surface tracking-tight leading-snug">
                                    <a href="{{ route('berita.show', $headlineArticle->slug) }}"
                                        class="hover:text-secondary transition-colors">
                                        {{ $headlineArticle->title }}
                                    </a>
                                </h2>
                                <p class="font-body-md text-body-md text-on-surface-variant line-clamp-4">
                                    {{ $headlineArticle->excerpt }}
                                </p>
                            </div>
                            <div
                                class="pt-space-lg mt-space-md flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
                                <div class="flex items-center gap-space-sm">
                                    <div
                                        class="w-9 h-9 rounded-full bg-surface-container-high flex items-center justify-center text-on-surface overflow-hidden">
                                        @if ($headlineArticle->user?->avatar)
                                            <img src="{{ asset('storage/' . $headlineArticle->user->avatar) }}"
                                                alt="{{ $headlineArticle->user->name }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <span class="material-symbols-outlined text-[20px]">edit_note</span>
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span
                                            class="font-label-sm text-label-sm text-on-surface">{{ $headlineArticle->user->name ?? 'Tim Redaksi' }}</span>
                                        <span
                                            class="font-code-inline text-code-inline text-on-surface-variant capitalize">{{ $headlineArticle->user->role ?? 'Humas' }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-space-xs self-end sm:self-auto">
                                    <a class="inline-flex items-center gap-space-xs bg-primary text-on-primary font-label-md text-label-md px-space-lg py-2.5 rounded-lg hover:bg-surface-container-highest hover:text-on-surface transition-colors cursor-pointer"
                                        href="{{ route('berita.show', $headlineArticle->slug) }}">
                                        <span>Baca Selengkapnya</span>
                                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </article>
                </section>
            @endif

            <!-- 2. Pill Tabs & Sort Bar -->
            <section class="w-full flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0 -mx-1 px-1">
                    <a href="{{ route('home', array_merge(request()->except('page'), ['kategori' => 'all'])) }}"
                        class="px-space-md py-2 rounded-full font-label-md text-label-md shrink-0 whitespace-nowrap transition-colors {{ !request('kategori') || request('kategori') === 'all' ? 'bg-surface-container-highest text-on-surface font-semibold' : 'bg-surface-container-low text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                        Semua ({{ $totalPublished }})
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('home', array_merge(request()->except('page'), ['kategori' => $cat->slug])) }}"
                            class="px-space-md py-2 rounded-full font-label-md text-label-md shrink-0 whitespace-nowrap transition-colors {{ request('kategori') === $cat->slug ? 'bg-surface-container-highest text-on-surface font-semibold' : 'bg-surface-container-low text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                            {{ $cat->name }} ({{ $cat->articles_count }})
                        </a>
                    @endforeach
                </div>

                <form action="{{ route('home') }}" method="GET"
                    class="flex items-center gap-space-sm self-end sm:self-auto shrink-0">
                    @if (request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <span class="font-label-sm text-label-sm text-on-surface-variant">Urutkan:</span>
                    <div class="relative">
                        <select name="sort" onchange="this.form.submit()"
                            class="appearance-none bg-surface-container-lowest text-on-surface font-label-md text-label-md px-space-md py-1.5 rounded-lg pr-8 shadow-sm cursor-pointer focus:outline-none">
                            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Terbaru</option>
                            <option value="popular" @selected(request('sort') === 'popular')>Paling Banyak Dibaca</option>
                            <option value="oldest" @selected(request('sort') === 'oldest')>Terlama</option>
                        </select>
                        <span
                            class="material-symbols-outlined absolute right-2 top-1/2 -translate-y-1/2 text-[16px] text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>
                </form>
            </section>

            <!-- 3. Asymmetric Content Grid + Sidebar -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg lg:gap-space-xl items-start">
                <!-- Articles Column -->
                <div class="lg:col-span-8 flex flex-col gap-space-lg min-w-0">
                    @forelse ($articles as $article)
                        <article
                            class="article-card bg-surface-container-lowest rounded-xl p-space-md sm:p-space-lg shadow-sm hover:shadow-md transition-shadow flex flex-col sm:flex-row gap-space-md sm:gap-space-lg">
                            <div
                                class="sm:w-56 h-48 sm:h-auto rounded-lg overflow-hidden shrink-0 bg-surface-container-high relative">
                                <a href="{{ route('berita.show', $article->slug) }}" class="block w-full h-full">
                                    <div class="w-full h-full bg-cover bg-center hover:scale-105 transition-transform duration-300"
                                        role="img" aria-label="{{ $article->title }}"
                                        style="background-image: url('{{ $article->thumbnail_url }}');"></div>
                                </a>
                                <span
                                    class="absolute top-2 left-2 px-2 py-0.5 rounded text-[11px] font-semibold uppercase text-white tracking-wider"
                                    style="background-color: {{ $article->category->color_code ?? '#0055A5' }}">
                                    {{ $article->category->name ?? 'Berita' }}
                                </span>
                            </div>
                            <div class="flex-1 flex flex-col justify-between min-w-0">
                                <div class="flex flex-col gap-space-xs">
                                    <div
                                        class="flex flex-wrap items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm">
                                        <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                                        <span aria-hidden="true">•</span>
                                        <span>{{ $article->read_time }}</span>
                                        <span aria-hidden="true">•</span>
                                        <span class="flex items-center gap-1">
                                            <span class="material-symbols-outlined text-[14px]">visibility</span>
                                            {{ number_format($article->views_count) }}
                                        </span>
                                    </div>
                                    <h3
                                        class="font-headline-sm text-headline-sm text-on-surface tracking-tight hover:text-secondary cursor-pointer">
                                        <a href="{{ route('berita.show', $article->slug) }}">{{ $article->title }}</a>
                                    </h3>
                                    <p class="font-body-md text-body-md text-on-surface-variant line-clamp-2 mt-1">
                                        {{ $article->excerpt }}
                                    </p>
                                </div>
                                <div
                                    class="mt-space-md pt-space-sm flex flex-wrap items-center justify-between gap-space-xs">
                                    <div
                                        class="flex items-center gap-space-xs text-on-surface-variant font-label-sm text-label-sm">
                                        <span class="material-symbols-outlined text-[16px]">person</span>
                                        <span>Oleh: {{ $article->user->name ?? 'Redaksi' }}</span>
                                    </div>
                                    <a class="font-label-md text-label-md text-primary font-semibold hover:underline flex items-center gap-1"
                                        href="{{ route('berita.show', $article->slug) }}">
                                        <span>Selengkapnya</span>
                                        <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="bg-surface-container-lowest rounded-xl p-space-xl text-center shadow-sm">
                            <span class="material-symbols-outlined text-[40px] text-outline mb-2">article</span>
                            <p class="font-body-md text-body-md text-on-surface-variant">Belum ada berita atau artikel yang
                                dipublikasikan.</p>
                        </div>
                    @endforelse

                    <!-- Pagination Laravel -->
                    @if ($articles->hasPages())
                        <div class="mt-space-md">
                            {{ $articles->links() }}
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <aside class="lg:col-span-4 flex flex-col gap-space-lg">
                    <!-- Sambutan Kepala Sekolah -->
                    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                        <div
                            class="w-full aspect-[3/4] max-h-80 rounded-lg overflow-hidden bg-surface-container-high border border-outline-variant/30">
                            <img src="{{ asset('assets/foto/kepsek-sman1pare.jpg') }}"
                                alt="Kepala SMAN 1 Pare — Sukamto, S.Pd"
                                onerror="this.style.display='none'; this.nextElementSibling?.classList.remove('hidden');"
                                class="w-full h-full object-cover object-top" />
                            <div class="hidden w-full h-full flex items-center justify-center text-on-surface-variant">
                                <span class="material-symbols-outlined text-[40px]">person</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <span class="font-label-sm text-[11px] uppercase tracking-wider text-secondary font-semibold">
                                Kepala Sekolah
                            </span>
                            <h2 class="font-title-md text-title-md text-on-surface leading-snug">
                                Sukamto, S.Pd
                            </h2>
                            <p class="font-body-sm text-on-surface-variant">
                                SMAN Negeri 1 Pare
                            </p>
                            <p class="font-body-sm text-on-surface-variant leading-relaxed mt-1">
                                “Komitmen kami menghadirkan layanan pendidikan dan informasi publik yang transparan,
                                berintegritas, serta adaptif.”
                            </p>
                        </div>

                        <a href="{{ \Illuminate\Support\Facades\Route::has('profil') ? route('profil') : url('/profil') }}"
                            class="font-label-md text-label-md text-primary font-semibold hover:underline inline-flex items-center gap-1">
                            <span>Profil &amp; Sambutan</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>
                    <!-- Breaking News / Pengumuman Penting -->
                    <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-space-xs">
                                <span class="material-symbols-outlined text-[20px] text-error">campaign</span>
                                <h2 class="font-title-md text-title-md text-on-surface">Kabar Penting &amp; Breaking</h2>
                            </div>
                            <span
                                class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold">Resmi</span>
                        </div>
                        <div class="flex flex-col gap-space-sm">
                            @forelse ($breakingNews as $item)
                                <a class="p-space-sm rounded-lg bg-surface-container-low hover:bg-surface-container transition-colors flex flex-col gap-1"
                                    href="{{ route('berita.show', $item->slug) }}">
                                    <div class="flex items-center justify-between gap-space-xs">
                                        <span
                                            class="px-2 py-0.5 rounded bg-error text-on-error font-label-sm text-[11px] font-semibold">
                                            {{ $item->category->name ?? 'Penting' }}
                                        </span>
                                        <span class="font-code-inline text-code-inline text-on-surface-variant">
                                            {{ $item->published_at?->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    <h3 class="font-label-md text-label-md text-on-surface font-semibold mt-1">
                                        {{ $item->title }}</h3>
                                    <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2">
                                        {{ $item->excerpt }}</p>
                                </a>
                            @empty
                                <p class="font-body-sm text-body-sm text-on-surface-variant">Tidak ada pengumuman mendesak
                                    saat ini.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Widget Agenda Kalender Akademik -->
                    @php
                        use Carbon\Carbon;

                        $now = Carbon::now();
                        $year = (int) request('cal_year', $now->year);
                        $month = (int) request('cal_month', $now->month);

                        $activeDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
                        $daysInMonth = $activeDate->daysInMonth;
                        $startDayOfWeek = ($activeDate->dayOfWeek + 6) % 7;

                        $prevDate = (clone $activeDate)->subMonth();
                        $nextDate = (clone $activeDate)->addMonth();

                        $eventsForMonth =
                            $monthEvents ??
                            \App\Models\AcademicCalendar::where(function ($q) use ($activeDate) {
                                $start = (clone $activeDate)->startOfMonth();
                                $end = (clone $activeDate)->endOfMonth();
                                $q->whereBetween('start_date', [$start, $end])
                                    ->orWhereBetween('end_date', [$start, $end])
                                    ->orWhere(function ($sub) use ($start, $end) {
                                        $sub->where('start_date', '<=', $start)->where('end_date', '>=', $end);
                                    });
                            })
                                ->orderBy('start_date')
                                ->get();

                        $eventsByDay = [];
                        for ($d = 1; $d <= $daysInMonth; $d++) {
                            $dateCheck = Carbon::createFromDate(
                                $activeDate->year,
                                $activeDate->month,
                                $d,
                            )->toDateString();
                            $matched = $eventsForMonth->filter(function ($ev) use ($dateCheck) {
                                $s = $ev->start_date->toDateString();
                                $e = ($ev->end_date ?? $ev->start_date)->toDateString();
                                return $dateCheck >= $s && $dateCheck <= $e;
                            });
                            if ($matched->isNotEmpty()) {
                                $eventsByDay[$d] = $matched->values();
                            }
                        }

                        $daysHeader = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
                    @endphp

                    <!-- Widget Kalender Akademik (Gaya Kalender Windows) -->
                    <div id="win-mini-calendar"
                        class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-space-xs">
                                <span class="material-symbols-outlined text-[20px] text-secondary">calendar_month</span>
                                <h2 class="font-title-md text-title-md text-on-surface">Kalender Akademik</h2>
                            </div>
                            <a href="{{ route('kalender.index') }}"
                                class="font-label-sm text-label-sm text-primary font-semibold hover:underline">
                                Lengkap
                            </a>
                        </div>

                        <div class="flex items-center justify-between bg-surface-container-low px-3 py-2 rounded-lg">
                            <button type="button" id="cal-prev-btn" data-year="{{ $prevDate->year }}"
                                data-month="{{ $prevDate->month }}"
                                class="w-7 h-7 rounded-md hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer"
                                title="Bulan Sebelumnya">
                                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                            </button>

                            <div class="flex items-center gap-2">
                                <span id="cal-month-title"
                                    class="font-label-md text-label-md text-on-surface font-semibold">
                                    {{ $activeDate->translatedFormat('F Y') }}
                                </span>
                                <button type="button" id="cal-today-btn" data-year="{{ $now->year }}"
                                    data-month="{{ $now->month }}"
                                    class="text-[11px] px-2 py-0.5 rounded bg-surface-container-highest text-on-surface hover:bg-primary hover:text-on-primary transition-colors cursor-pointer"
                                    title="Kembali ke Hari Ini">
                                    Hari Ini
                                </button>
                            </div>

                            <button type="button" id="cal-next-btn" data-year="{{ $nextDate->year }}"
                                data-month="{{ $nextDate->month }}"
                                class="w-7 h-7 rounded-md hover:bg-surface-container-high flex items-center justify-center text-on-surface-variant hover:text-on-surface transition-colors cursor-pointer"
                                title="Bulan Berikutnya">
                                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                            </button>
                        </div>

                        <div class="grid grid-cols-7 gap-1 text-center">
                            @foreach ($daysHeader as $idx => $dayName)
                                <div
                                    class="py-1 font-label-sm text-[11px] font-semibold {{ $idx === 6 ? 'text-error' : 'text-on-surface-variant' }}">
                                    {{ $dayName }}
                                </div>
                            @endforeach
                        </div>

                        <div id="cal-days-grid" class="grid grid-cols-7 gap-1 text-center">
                            @for ($empty = 0; $empty < $startDayOfWeek; $empty++)
                                <div class="h-9"></div>
                            @endfor

                            @for ($day = 1; $day <= $daysInMonth; $day++)
                                @php
                                    $cellDate = Carbon::createFromDate($activeDate->year, $activeDate->month, $day);
                                    $isToday = $cellDate->isSameDay($now);
                                    $isSunday = $cellDate->isSunday();
                                    $dayEvents = $eventsByDay[$day] ?? collect();
                                    $hasEvent = $dayEvents->isNotEmpty();
                                    $dotColor = $hasEvent ? $dayEvents->first()->color_code : '#0055A5';

                                    $dayEventsPayload = $dayEvents
                                        ->map(function ($e) {
                                            return [
                                                'title' => $e->title,
                                                'category' => $e->category_label,
                                                'date' => $e->formatted_date,
                                                'color' => $e->color_code,
                                                'description' => $e->description,
                                            ];
                                        })
                                        ->values()
                                        ->all();
                                @endphp

                                <button type="button" data-day="{{ $day }}"
                                    data-date-label="{{ $cellDate->translatedFormat('l, d F Y') }}"
                                    data-events="{{ json_encode($dayEventsPayload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) }}"
                                    class="cal-day-cell relative h-9 rounded-lg flex flex-col items-center justify-center text-xs font-medium transition-all cursor-pointer
                                    {{ $isToday ? 'bg-primary text-on-primary font-bold shadow-2xs ring-2 ring-primary/30' : ($isSunday ? 'text-error hover:bg-surface-container-low' : 'text-on-surface hover:bg-surface-container-low') }}">
                                    <span>{{ $day }}</span>
                                    @if ($hasEvent)
                                        <span
                                            class="w-1.5 h-1.5 rounded-full mt-0.5 {{ $isToday ? 'bg-on-primary' : '' }}"
                                            style="{{ $isToday ? '' : 'background-color: ' . $dotColor }}"></span>
                                    @endif
                                </button>
                            @endfor
                        </div>

                        <div id="cal-selected-detail"
                            class="p-space-sm rounded-lg bg-surface-container-low border border-outline-variant/25 flex flex-col gap-1.5">
                            <div class="flex items-center justify-between">
                                <span id="cal-detail-date"
                                    class="font-label-sm text-label-sm font-semibold text-on-surface">
                                    {{ $now->translatedFormat('l, d F Y') }}
                                </span>
                                <span id="cal-detail-count" class="text-[11px] text-on-surface-variant">
                                    {{ isset($eventsByDay[$now->day]) && $activeDate->isSameMonth($now) ? $eventsByDay[$now->day]->count() . ' agenda' : 'Pilih tanggal' }}
                                </span>
                            </div>

                            <div id="cal-detail-list" class="flex flex-col gap-1.5">
                                @php
                                    $todayEvents =
                                        $activeDate->isSameMonth($now) && isset($eventsByDay[$now->day])
                                            ? $eventsByDay[$now->day]
                                            : $eventsForMonth->take(2);
                                @endphp

                                @forelse ($todayEvents as $ev)
                                    <div class="p-2 rounded-md bg-surface-container-lowest border-l-2 text-left"
                                        style="border-left-color: {{ $ev->color_code }}">
                                        <div class="flex items-center justify-between gap-1">
                                            <span class="text-[10px] font-bold uppercase"
                                                style="color: {{ $ev->color_code }}">{{ $ev->category_label }}</span>
                                            <span
                                                class="text-[10px] text-on-surface-variant">{{ $ev->formatted_date }}</span>
                                        </div>
                                        <p class="text-xs font-semibold text-on-surface leading-snug mt-0.5">
                                            {{ $ev->title }}</p>
                                    </div>
                                @empty
                                    <p class="text-xs text-on-surface-variant">Klik tanggal bertanda titik untuk melihat
                                        detail agenda akademik.</p>
                                @endforelse
                            </div>
                        </div>

                        <a href="{{ route('kalender.index') }}"
                            class="w-full py-2 rounded-lg bg-surface-container-low hover:bg-surface-container text-center font-label-md text-label-md text-on-surface font-medium transition-colors flex items-center justify-center gap-1">
                            <span>Buka Kalender Akademik Lengkap</span>
                            <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                        </a>
                    </div>

                    <!-- Kontak Humas -->
                    <div class="bg-surface-container-low rounded-xl p-space-lg flex flex-col gap-space-sm">
                        <span class="font-title-md text-title-md text-on-surface">Kontak Hubungan Masyarakat</span>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">Untuk keperluan liputan media
                            eksternal, konfirmasi prestasi, atau permintaan wawancara dinas:</p>
                        <div class="flex flex-col gap-1 text-on-surface font-label-md text-label-md mt-1">
                            <span class="flex items-center gap-2 break-all">
                                <span
                                    class="material-symbols-outlined text-[18px] text-secondary shrink-0">mail</span>humas@sman1pare.sch.id
                            </span>
                            <span class="flex items-center gap-2">
                                <span
                                    class="material-symbols-outlined text-[18px] text-secondary shrink-0">phone_iphone</span>(0354)
                                391132 ext. 104
                            </span>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Carousel Foto Halaman Utama
            const carousel = document.getElementById('event-carousel');
            const track = document.getElementById('event-carousel-track');
            if (carousel && track) {
                const total = parseInt(carousel.getAttribute('data-total') || '0', 10);
                const autoplayMs = parseInt(carousel.getAttribute('data-autoplay') || '6000', 10);
                const prevCarouselBtn = document.getElementById('carousel-prev');
                const nextCarouselBtn = document.getElementById('carousel-next');
                const dots = Array.from(carousel.querySelectorAll('[data-carousel-dot]'));
                let activeIndex = 0;
                let autoplayTimer = null;

                function updateCarousel(index) {
                    if (total <= 1) return;
                    activeIndex = (index + total) % total;
                    track.style.transform = `translateX(-${activeIndex * 100}%)`;
                    dots.forEach((dot, i) => {
                        const isActive = i === activeIndex;
                        dot.setAttribute('aria-selected', isActive ? 'true' : 'false');
                        dot.className =
                            `h-2.5 rounded-full transition-all cursor-pointer ${isActive ? 'w-7 bg-tertiary' : 'w-2.5 bg-palette-mint/50 hover:bg-palette-mint/80'}`;
                    });
                }

                function startAutoplay() {
                    stopAutoplay();
                    if (total <= 1 || autoplayMs <= 0) return;
                    autoplayTimer = setInterval(() => updateCarousel(activeIndex + 1), autoplayMs);
                }

                function stopAutoplay() {
                    if (autoplayTimer) {
                        clearInterval(autoplayTimer);
                        autoplayTimer = null;
                    }
                }

                prevCarouselBtn?.addEventListener('click', () => updateCarousel(activeIndex - 1));
                nextCarouselBtn?.addEventListener('click', () => updateCarousel(activeIndex + 1));
                dots.forEach((dot) => {
                    dot.addEventListener('click', () => {
                        const idx = parseInt(dot.getAttribute('data-carousel-dot') || '0', 10);
                        updateCarousel(idx);
                    });
                });

                carousel.addEventListener('mouseenter', stopAutoplay);
                carousel.addEventListener('mouseleave', startAutoplay);
                carousel.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') {
                        e.preventDefault();
                        updateCarousel(activeIndex - 1);
                    } else if (e.key === 'ArrowRight') {
                        e.preventDefault();
                        updateCarousel(activeIndex + 1);
                    }
                });

                startAutoplay();
            }

            // Kalender Mini Windows
            const widget = document.getElementById('win-mini-calendar');
            if (!widget) return;

            const monthTitleEl = document.getElementById('cal-month-title');
            const daysGridEl = document.getElementById('cal-days-grid');
            const prevBtn = document.getElementById('cal-prev-btn');
            const nextBtn = document.getElementById('cal-next-btn');
            const todayBtn = document.getElementById('cal-today-btn');
            const detailDateEl = document.getElementById('cal-detail-date');
            const detailCountEl = document.getElementById('cal-detail-count');
            const detailListEl = document.getElementById('cal-detail-list');

            function escapeHtml(str) {
                if (!str) return '';
                return String(str)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }

            function renderDetail(dateLabel, events) {
                detailDateEl.textContent = dateLabel;
                detailCountEl.textContent = events.length > 0 ? `${events.length} agenda` : 'Tidak ada agenda';

                if (!events || events.length === 0) {
                    detailListEl.innerHTML =
                        `<p class="text-xs text-on-surface-variant">Tidak ada agenda akademik terjadwal pada tanggal ini.</p>`;
                    return;
                }

                detailListEl.innerHTML = events.map(ev => `
            <div class="p-2 rounded-md bg-surface-container-lowest border-l-2 text-left" style="border-left-color: ${escapeHtml(ev.color)}">
                <div class="flex items-center justify-between gap-1">
                    <span class="text-[10px] font-bold uppercase" style="color: ${escapeHtml(ev.color)}">${escapeHtml(ev.category)}</span>
                    <span class="text-[10px] text-on-surface-variant">${escapeHtml(ev.date)}</span>
                </div>
                <p class="text-xs font-semibold text-on-surface leading-snug mt-0.5">${escapeHtml(ev.title)}</p>
                ${ev.description ? `<p class="text-[11px] text-on-surface-variant mt-0.5 line-clamp-2">${escapeHtml(ev.description)}</p>` : ''}
            </div>
        `).join('');
            }

            function bindDayClicks() {
                const dayCells = widget.querySelectorAll('.cal-day-cell');
                dayCells.forEach(cell => {
                    cell.addEventListener('click', () => {
                        dayCells.forEach(c => c.classList.remove('ring-2', 'ring-secondary',
                            'bg-surface-container'));
                        cell.classList.add('ring-2', 'ring-secondary');

                        const dateLabel = cell.getAttribute('data-date-label');
                        const events = JSON.parse(cell.getAttribute('data-events') || '[]');
                        renderDetail(dateLabel, events);
                    });
                });
            }

            async function loadMonth(year, month) {
                daysGridEl.style.opacity = '0.45';

                try {
                    const url = new URL("{{ route('kalender.grid') }}", window.location.origin);
                    url.searchParams.set('year', year);
                    url.searchParams.set('month', month);

                    const res = await fetch(url.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });
                    if (!res.ok) throw new Error('Gagal memuat kalender');

                    const data = await res.json();

                    monthTitleEl.textContent = data.month_title;
                    prevBtn.setAttribute('data-year', data.prev.year);
                    prevBtn.setAttribute('data-month', data.prev.month);
                    nextBtn.setAttribute('data-year', data.next.year);
                    nextBtn.setAttribute('data-month', data.next.month);

                    let html = '';
                    for (let i = 0; i < data.start_day_offset; i++) {
                        html += `<div class="h-9"></div>`;
                    }

                    data.days.forEach(d => {
                        const hasEvent = d.events && d.events.length > 0;
                        const cellClass = d.is_today ?
                            'bg-primary text-on-primary font-bold shadow-2xs ring-2 ring-primary/30' :
                            (d.is_sunday ?
                                'text-error hover:bg-surface-container-low' :
                                'text-on-surface hover:bg-surface-container-low');

                        const dotHtml = hasEvent ?
                            `<span class="w-1.5 h-1.5 rounded-full mt-0.5 ${d.is_today ? 'bg-on-primary' : ''}" style="${d.is_today ? '' : 'background-color: ' + escapeHtml(d.dot_color)}"></span>` :
                            '';

                        html += `
                    <button type="button"
                        data-day="${d.day}"
                        data-date-label="${escapeHtml(d.date_label)}"
                        data-events="${escapeHtml(JSON.stringify(d.events))}"
                        class="cal-day-cell relative h-9 rounded-lg flex flex-col items-center justify-center text-xs font-medium transition-all cursor-pointer ${cellClass}">
                        <span>${d.day}</span>
                        ${dotHtml}
                    </button>
                `;
                    });

                    daysGridEl.innerHTML = html;
                    bindDayClicks();

                    const todayCell = daysGridEl.querySelector('.cal-day-cell.bg-primary');
                    if (todayCell) {
                        renderDetail(
                            todayCell.getAttribute('data-date-label'),
                            JSON.parse(todayCell.getAttribute('data-events') || '[]')
                        );
                    } else {
                        detailDateEl.textContent = data.month_title;
                        detailCountEl.textContent = data.fallback_events.length > 0 ?
                            `${data.fallback_events.length} agenda` : 'Tidak ada agenda';
                        if (data.fallback_events.length > 0) {
                            detailListEl.innerHTML = data.fallback_events.map(ev => `
                        <div class="p-2 rounded-md bg-surface-container-lowest border-l-2 text-left" style="border-left-color: ${escapeHtml(ev.color)}">
                            <div class="flex items-center justify-between gap-1">
                                <span class="text-[10px] font-bold uppercase" style="color: ${escapeHtml(ev.color)}">${escapeHtml(ev.category)}</span>
                                <span class="text-[10px] text-on-surface-variant">${escapeHtml(ev.date)}</span>
                            </div>
                            <p class="text-xs font-semibold text-on-surface leading-snug mt-0.5">${escapeHtml(ev.title)}</p>
                        </div>
                    `).join('');
                        } else {
                            detailListEl.innerHTML =
                                `<p class="text-xs text-on-surface-variant">Tidak ada agenda akademik pada bulan ini.</p>`;
                        }
                    }
                } catch (err) {
                    console.error(err);
                } finally {
                    daysGridEl.style.opacity = '1';
                }
            }

            bindDayClicks();

            [prevBtn, nextBtn, todayBtn].forEach(btn => {
                if (!btn) return;
                btn.addEventListener('click', () => {
                    loadMonth(btn.getAttribute('data-year'), btn.getAttribute('data-month'));
                });
            });
        });
    </script>
@endsection
