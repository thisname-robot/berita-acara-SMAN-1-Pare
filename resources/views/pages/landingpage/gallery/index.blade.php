@extends('layouts.app')

@section('title', 'Galeri Kegiatan - SMAN 1 Pare')

@section('content')
    {{-- Header Galeri --}}
    <section class="bg-palette-midnight text-palette-mint border-b border-palette-teal/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
            <div class="max-w-3xl space-y-4">
                <div
                    class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-palette-slate text-palette-mint text-label-sm">
                    <span class="material-symbols-outlined text-[16px]">photo_library</span>
                    <span>DOKUMENTASI & ARSIP</span>
                </div>

                <h1
                    class="font-display-hero-mobile lg:font-display-hero text-display-hero-mobile lg:text-display-hero text-palette-mint">
                    Galeri Kegiatan Sekolah
                </h1>

                <p class="font-body-md lg:font-body-lg text-body-md lg:text-body-lg text-palette-mint/80">
                    Kumpulan dokumentasi foto kegiatan akademik, prestasi siswa, ekstrakurikuler, dan momen penting SMAN 1
                    Pare.
                </p>
            </div>
        </div>
    </section>

    {{-- Filter Tahun & Pencarian --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
        <div
            class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-palette-midnight/15">
            <div class="flex items-center gap-2 overflow-x-auto pb-1">
                <a href="{{ route('galleries.index') }}"
                    class="px-4 py-2 rounded-full text-label-sm whitespace-nowrap transition-colors {{ !request('year') ? 'bg-palette-midnight text-palette-mint' : 'bg-palette-midnight/10 text-palette-midnight hover:bg-palette-slate hover:text-palette-mint' }}">
                    Semua Tahun
                </a>

                @foreach ($years as $year)
                    <a href="{{ route('galleries.index', array_merge(request()->except('page'), ['year' => $year])) }}"
                        class="px-4 py-2 rounded-full text-label-sm whitespace-nowrap transition-colors {{ request('year') == $year ? 'bg-palette-midnight text-palette-mint' : 'bg-palette-midnight/10 text-palette-midnight hover:bg-palette-slate hover:text-palette-mint' }}">
                        Tahun {{ $year }}
                    </a>
                @endforeach
            </div>

            <form action="{{ route('galleries.index') }}" method="GET" class="w-full md:w-72">
                @if (request('year'))
                    <input type="hidden" name="year" value="{{ request('year') }}">
                @endif
                <div class="relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari album kegiatan..."
                        class="w-full pl-10 pr-4 py-2 rounded-lg bg-white/85 border border-palette-midnight/20 text-palette-midnight placeholder-palette-midnight/50 text-body-sm focus:outline-none focus:border-palette-slate" />
                    <span class="material-symbols-outlined absolute left-3 top-2 text-[19px] text-palette-midnight/60">
                        search
                    </span>
                </div>
            </form>
        </div>
    </section>

    {{-- Grid Folder / Album Galeri --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 lg:py-10">
        @if ($galleries->count())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($galleries as $gallery)
                    <a href="{{ route('galleries.show', $gallery->slug) }}"
                        class="group flex flex-col overflow-hidden rounded-xl bg-palette-midnight text-palette-mint border border-palette-slate/40 shadow-md hover:-translate-y-1 transition-all duration-200">
                        {{-- Cover Album --}}
                        <div class="relative aspect-[16/10] bg-palette-slate overflow-hidden">
                            @if ($gallery->cover_image)
                                <img src="{{ asset('storage/' . $gallery->cover_image) }}" alt="{{ $gallery->title }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <span
                                        class="material-symbols-outlined text-5xl text-palette-mint/40">folder_special</span>
                                </div>
                            @endif

                            {{-- Badge Jumlah Foto --}}
                            <div
                                class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-palette-midnight/90 text-palette-mint text-label-sm backdrop-blur-sm border border-palette-teal/30">
                                <span class="material-symbols-outlined text-[15px] text-palette-teal">photo_camera</span>
                                <span>{{ $gallery->photos_count }} Foto</span>
                            </div>
                        </div>

                        {{-- Info Album --}}
                        <div class="flex flex-col flex-1 p-5 space-y-3">
                            <div class="flex items-center gap-2 text-body-sm text-palette-teal">
                                <span class="material-symbols-outlined text-[16px]">event</span>
                                <span>
                                    {{ $gallery->event_date ? $gallery->event_date->translatedFormat('d F Y') : $gallery->created_at->translatedFormat('d F Y') }}
                                </span>
                            </div>

                            <h2
                                class="font-title-md text-title-md text-palette-mint group-hover:text-palette-teal transition-colors line-clamp-2">
                                {{ $gallery->title }}
                            </h2>

                            @if ($gallery->description)
                                <p class="text-body-sm text-palette-mint/75 line-clamp-2 flex-1">
                                    {{ $gallery->description }}
                                </p>
                            @else
                                <div class="flex-1"></div>
                            @endif

                            <div
                                class="pt-3 border-t border-palette-slate/40 flex items-center justify-between text-body-sm text-palette-mint/70">
                                <span>Oleh {{ $gallery->user->name ?? 'Tim Dokumentasi' }}</span>
                                <span
                                    class="inline-flex items-center gap-1 text-palette-teal font-medium group-hover:text-palette-mint">
                                    <span>Buka Album</span>
                                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $galleries->links() }}
            </div>
        @else
            <div
                class="rounded-xl bg-palette-midnight text-palette-mint p-12 text-center space-y-3 border border-palette-slate/40">
                <span class="material-symbols-outlined text-5xl text-palette-teal">perm_media</span>
                <h3 class="font-headline-sm text-headline-sm">Belum Ada Album Galeri</h3>
                <p class="text-body-md text-palette-mint/75 max-w-md mx-auto">
                    Dokumentasi kegiatan yang kamu cari belum tersedia atau belum dipublikasikan.
                </p>
            </div>
        @endif
    </section>
@endsection
