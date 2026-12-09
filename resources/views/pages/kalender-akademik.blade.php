@extends('layouts.app')

@section('title', 'Kalender Akademik - SMAN 1 Pare')

@section('content')
    <div class="flex flex-col w-full">
        <!-- ============ HEADER & FILTER ============ -->
        <section class="w-full bg-surface-container-low py-space-lg">
            <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter flex flex-col gap-space-md">
                <nav class="flex items-center gap-space-xs font-label-sm text-label-sm text-on-surface-variant"
                    aria-label="Breadcrumb">
                    <a class="hover:text-on-surface transition-colors" href="{{ route('home') }}">Beranda</a>
                    <span class="material-symbols-outlined text-[16px] text-outline">chevron_right</span>
                    <span class="text-on-surface">Kalender Akademik</span>
                </nav>

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
                    <div class="max-w-3xl flex flex-col gap-space-xs">
                        <span
                            class="font-label-sm text-label-sm text-secondary tracking-wider uppercase font-semibold">Agenda
                            Pendidikan Resmi</span>
                        <h1
                            class="font-headline-lg-mobile lg:font-headline-lg text-headline-lg-mobile lg:text-headline-lg text-on-surface tracking-tight">
                            Kalender Akademik SMAN 1 Pare
                        </h1>
                        <p class="font-body-md text-body-md text-on-surface-variant mt-1">
                            Jadwal kegiatan belajar mengajar, pelaksanaan asesmen/ujian, pembagian rapor, kegiatan
                            kesiswaan, dan hari libur resmi sekolah.
                        </p>
                    </div>
                    <div
                        class="shrink-0 flex items-center gap-space-xs bg-surface-container-lowest px-space-md py-space-sm rounded-lg shadow-sm self-start md:self-auto">
                        <span class="material-symbols-outlined text-[18px] text-secondary">school</span>
                        <span class="font-label-md text-label-md text-on-surface font-semibold">T.A.
                            {{ $academicYear }}</span>
                    </div>
                </div>

                <!-- Filter Form -->
                <form action="{{ route('kalender.index') }}" method="GET"
                    class="mt-space-sm p-space-sm bg-surface-container-lowest rounded-xl shadow-sm grid grid-cols-1 sm:grid-cols-4 gap-space-sm">
                    <div class="relative">
                        <select name="tahun"
                            class="w-full appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md px-space-md py-2.5 rounded-lg pr-9 focus:outline-none cursor-pointer">
                            @foreach ($availableYears as $year)
                                <option value="{{ $year }}" @selected($academicYear === $year)>Tahun Ajaran
                                    {{ $year }}</option>
                            @endforeach
                        </select>
                        <span
                            class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>

                    <div class="relative">
                        <select name="semester"
                            class="w-full appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md px-space-md py-2.5 rounded-lg pr-9 focus:outline-none cursor-pointer">
                            <option value="all" @selected($semester === 'all')>Semua Semester</option>
                            <option value="Ganjil" @selected($semester === 'Ganjil')>Semester Ganjil</option>
                            <option value="Genap" @selected($semester === 'Genap')>Semester Genap</option>
                        </select>
                        <span
                            class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>

                    <div class="relative">
                        <select name="kategori"
                            class="w-full appearance-none bg-surface-container-low text-on-surface font-label-md text-label-md px-space-md py-2.5 rounded-lg pr-9 focus:outline-none cursor-pointer">
                            <option value="all" @selected($category === 'all')>Semua Jenis Agenda</option>
                            <option value="ujian" @selected($category === 'ujian')>Ujian / Asesmen</option>
                            <option value="kegiatan" @selected($category === 'kegiatan')>Kegiatan Sekolah</option>
                            <option value="rapor" @selected($category === 'rapor')>Pembagian Rapor</option>
                            <option value="libur" @selected($category === 'libur')>Hari Libur</option>
                            <option value="ppdb" @selected($category === 'ppdb')>SPMB / PPDB</option>
                        </select>
                        <span
                            class="material-symbols-outlined absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-on-surface-variant pointer-events-none">expand_more</span>
                    </div>

                    <button type="submit"
                        class="bg-primary text-on-primary font-label-md text-label-md px-space-lg py-2.5 rounded-lg hover:bg-surface-container-highest hover:text-on-surface transition-colors flex items-center justify-center gap-space-xs cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">filter_list</span>
                        <span>Tampilkan Jadwal</span>
                    </button>
                </form>
            </div>
        </section>

        <!-- ============ TIMELINE PER BULAN ============ -->
        <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter w-full py-space-xl flex flex-col gap-space-xl">
            @forelse ($events as $monthName => $monthEvents)
                <section class="flex flex-col gap-space-md">
                    <div class="flex items-center gap-space-sm border-b border-outline-variant/40 pb-2">
                        <span class="material-symbols-outlined text-[22px] text-primary">calendar_month</span>
                        <h2 class="font-headline-md text-headline-md text-on-surface">{{ $monthName }}</h2>
                        <span
                            class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface font-label-sm text-label-sm">
                            {{ $monthEvents->count() }} Agenda
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
                        @foreach ($monthEvents as $event)
                            <div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm border-l-4 flex flex-col justify-between gap-space-sm hover:shadow-md transition-shadow"
                                style="border-left-color: {{ $event->color_code }}">
                                <div class="flex flex-col gap-space-xs">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold text-white"
                                            style="background-color: {{ $event->color_code }}">
                                            {{ $event->category_label }}
                                        </span>
                                        <span
                                            class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $event->status_badge['class'] }}">
                                            {{ $event->status_badge['label'] }}
                                        </span>
                                    </div>

                                    <h3 class="font-title-md text-title-md text-on-surface font-semibold mt-1">
                                        {{ $event->title }}
                                    </h3>

                                    @if ($event->description)
                                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                                            {{ $event->description }}
                                        </p>
                                    @endif
                                </div>

                                <div
                                    class="pt-space-sm mt-space-xs border-t border-outline-variant/20 flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
                                    <span class="flex items-center gap-1.5 text-on-surface font-medium">
                                        <span class="material-symbols-outlined text-[16px] text-secondary">event</span>
                                        {{ $event->formatted_date }}
                                    </span>
                                    <span>Semester {{ $event->semester }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="bg-surface-container-lowest rounded-xl p-space-xl text-center shadow-sm">
                    <span class="material-symbols-outlined text-[42px] text-outline mb-2">event_busy</span>
                    <p class="font-body-md text-body-md text-on-surface-variant">
                        Belum ada data agenda kalender akademik untuk filter yang dipilih.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
