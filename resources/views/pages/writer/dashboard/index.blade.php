@extends('layouts.writer')

@section('title', 'Dashboard Jurnalis - Portal Berita SMAN 1 Pare')

@section('content')
<div class="w-full min-h-screen bg-surface pb-space-xl">
    <!-- Header Konteks Jurnalis -->
    <section class="w-full bg-surface-container-low border-b border-outline-variant/50 py-space-lg">
        <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter flex flex-col md:flex-row md:items-center justify-between gap-space-md">
            <div class="flex items-center gap-space-md">
                <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-secondary-fixed text-on-secondary-fixed">
                            Ruang Redaksi Jurnalis
                        </span>
                        <span class="text-xs text-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight mt-1">
                        Halo, {{ $user->name }}
                    </h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Kelola naskah liputan, pantau status peninjauan editor, dan perbaiki catatan revisi artikel Anda.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-space-sm shrink-0">
                <a href="{{ route('writer.articles.create') }}"
                    class="min-h-[42px] inline-flex items-center gap-2 bg-primary hover:bg-primary-container text-on-primary font-semibold font-label-md text-label-md px-space-lg py-2.5 rounded-lg shadow-sm transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit_square</span>
                    <span>Tulis Berita Baru</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit"
                        class="min-h-[42px] inline-flex items-center gap-1.5 bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant text-on-surface font-label-md text-label-md px-space-md py-2.5 rounded-lg transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter pt-space-lg flex flex-col gap-space-lg">
        {{-- Notifikasi Status --}}
        @if (session('status'))
            <div role="status" class="rounded-xl bg-secondary-fixed border border-secondary/50 px-4 py-3 text-sm text-on-secondary-fixed flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- 1. Kartu Ringkasan Statistik Writer -->
        <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-space-md" aria-label="Ringkasan statistik tulisan">
            <!-- Draf -->
            <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface-variant">
                    <span class="font-label-sm text-label-sm">Draf Tersimpan</span>
                    <span class="material-symbols-outlined text-[20px] text-outline" aria-hidden="true">draft</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-surface mt-2">{{ $stats['draft'] }}</p>
                <span class="text-xs text-on-surface-variant mt-1">Belum diajukan ke redaksi</span>
            </div>

            <!-- Pending Review -->
            <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface-variant">
                    <span class="font-label-sm text-label-sm">Menunggu Review</span>
                    <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">hourglass_top</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-surface mt-2">{{ $stats['pending'] }}</p>
                <span class="text-xs text-on-surface-variant mt-1">Sedang diperiksa Editor</span>
            </div>

            <!-- Perlu Revisi -->
            <div class="bg-surface-container-low border border-primary/40 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface">
                    <span class="font-label-sm text-label-sm">Perlu Revisi</span>
                    <span class="material-symbols-outlined text-[20px] text-error" aria-hidden="true">rate_review</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-surface mt-2">{{ $stats['revision'] }}</p>
                <span class="text-xs text-on-surface-variant mt-1">Segera perbaiki naskah</span>
            </div>

            <!-- Terbit / Published -->
            <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface-variant">
                    <span class="font-label-sm text-label-sm">Berita Tayang</span>
                    <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">verified</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-surface mt-2">{{ $stats['published'] }}</p>
                <span class="text-xs text-on-surface-variant mt-1">Sudah dipublikasikan</span>
            </div>

            <!-- Total Pembaca -->
            <div class="col-span-2 sm:col-span-1 bg-secondary-fixed border border-secondary/40 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-secondary-fixed">
                    <span class="font-label-sm text-label-sm">Total Pembaca</span>
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">visibility</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-secondary-fixed mt-2">{{ number_format($stats['views']) }}</p>
                <span class="text-xs text-on-secondary-fixed-variant mt-1">Akumulasi tayangan artikel</span>
            </div>
        </section>

        <!-- 2. Grid Utama: Daftar Naskah Saya & Panduan Standar Redaksi -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
            <!-- Kolom Kiri (8 Kolom): Tabel Manajemen Artikel Writer -->
            <section class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant/60 rounded-xl shadow-sm overflow-hidden">
                <div class="p-space-lg border-b border-outline-variant/50 flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
                    <div>
                        <h2 class="font-title-md text-title-md text-on-surface">Daftar Naskah Saya</h2>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">
                            Pantau status artikel dari draf hingga tayang di portal utama.
                        </p>
                    </div>

                    <!-- Filter Status -->
                    <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                        @php
                            $currentStatus = request('status', 'all');
                            $tabs = [
                                'all'       => 'Semua (' . $stats['total'] . ')',
                                'draft'     => 'Draf (' . $stats['draft'] . ')',
                                'pending'   => 'Pending (' . $stats['pending'] . ')',
                                'revision'  => 'Revisi (' . $stats['revision'] . ')',
                                'published' => 'Tayang (' . $stats['published'] . ')',
                            ];
                        @endphp
                        @foreach ($tabs as $key => $label)
                            <a href="{{ route('writer.dashboard', ['status' => $key]) }}"
                                class="px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors {{ $currentStatus === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-highest hover:text-on-surface' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>
                </div>

                @if ($recentArticles->isEmpty())
                    <div class="p-space-xl text-center flex flex-col items-center gap-2">
                        <span class="material-symbols-outlined text-[40px] text-secondary" aria-hidden="true">post_add</span>
                        <p class="font-title-md text-title-md text-on-surface">Belum ada naskah pada kategori ini</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant max-w-md">
                            Mulai liput kegiatan sekolah, prestasi siswa, atau pengumuman OSIS dan ajukan naskah pertama Anda ke meja redaksi.
                        </p>
                        <a href="{{ route('writer.articles.create') }}"
                            class="mt-2 inline-flex items-center gap-1.5 bg-primary hover:bg-primary-container text-on-primary font-semibold text-xs px-4 py-2.5 rounded-lg transition-colors">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                            <span>Mulai Menulis</span>
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low border-b border-outline-variant/50 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">
                                    <th class="py-3.5 px-5">Judul Berita &amp; Kategori</th>
                                    <th class="py-3.5 px-4 text-center">Status</th>
                                    <th class="py-3.5 px-4 text-center">Pembaca</th>
                                    <th class="py-3.5 px-5 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/40 text-sm">
                                @foreach ($recentArticles as $article)
                                    <tr class="hover:bg-surface-container-low/60 transition-colors">
                                        <td class="py-4 px-5">
                                            <div class="flex items-start gap-3">
                                                <div class="w-14 h-10 rounded-md bg-surface-container-high overflow-hidden shrink-0 hidden sm:block">
                                                    @if ($article->thumbnail)
                                                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-outline">
                                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">image</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-on-surface line-clamp-1">
                                                        {{ $article->title }}
                                                    </p>
                                                    <div class="flex flex-wrap items-center gap-2 mt-1 text-xs text-on-surface-variant">
                                                        <span class="inline-flex items-center gap-1 font-medium text-on-surface">
                                                            <span class="w-2 h-2 rounded-full" style="background-color: {{ $article->category->color_code ?? '#73a5ca' }}"></span>
                                                            {{ $article->category->name ?? 'Tanpa Kategori' }}
                                                        </span>
                                                        <span>•</span>
                                                        <span>Diperbarui {{ $article->updated_at->diffForHumans() }}</span>
                                                    </div>

                                                    {{-- Tampilkan Catatan Revisi dari Editor jika ada --}}
                                                    @if (in_array($article->status, ['revision_needed', 'rejected']) && !empty($article->revision_note))
                                                        <div class="mt-2 p-2.5 rounded-lg bg-error-container/60 border border-error/20 text-xs text-on-error-container">
                                                            <span class="font-semibold">Catatan Editor:</span> {{ $article->revision_note }}
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-4 px-4 text-center whitespace-nowrap">
                                            @if ($article->status === 'published')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-secondary-fixed text-on-secondary-fixed">
                                                    Tayang
                                                </span>
                                            @elseif ($article->status === 'pending')
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-surface-container-highest text-on-surface">
                                                    Pending Review
                                                </span>
                                            @elseif (in_array($article->status, ['revision_needed', 'rejected']))
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-error-container text-on-error-container">
                                                    Perlu Revisi
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-surface-container text-on-surface-variant">
                                                    Draf
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-4 px-4 text-center font-mono text-xs text-on-surface-variant">
                                            {{ $article->status === 'published' ? number_format($article->views_count) : '-' }}
                                        </td>

                                        <td class="py-4 px-5 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                @if ($article->status === 'published')
                                                    <a href="{{ route('berita.show', $article->slug) }}" target="_blank"
                                                        class="min-w-[34px] min-h-[34px] rounded-md border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:text-on-surface hover:bg-surface-container-highest inline-flex items-center justify-center transition-colors"
                                                        title="Lihat Berita Tayang" aria-label="Lihat Berita Tayang">
                                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                                                    </a>
                                                @endif

                                                {{-- Writer hanya bisa edit jika status draft, revision_needed, atau pending --}}
                                                @if ($article->status !== 'published')
                                                    <a href="{{ route('writer.articles.edit', $article) }}"
                                                        class="min-w-[34px] min-h-[34px] rounded-md border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-highest inline-flex items-center justify-center transition-colors"
                                                        title="Sunting Naskah" aria-label="Sunting Naskah">
                                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                                    </a>
                                                @endif

                                                @if ($article->status === 'draft')
                                                    <form action="{{ route('writer.articles.destroy', $article) }}" method="POST"
                                                        onsubmit="return confirm('Hapus draf artikel ini secara permanen?')" class="inline-flex">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="min-w-[34px] min-h-[34px] rounded-md text-error hover:bg-error-container/60 inline-flex items-center justify-center transition-colors cursor-pointer"
                                                            title="Hapus Draf" aria-label="Hapus Draf">
                                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($recentArticles->hasPages())
                        <div class="p-space-md border-t border-outline-variant/50">
                            {{ $recentArticles->links() }}
                        </div>
                    @endif
                @endif
            </section>

            <!-- Kolom Kanan (4 Kolom): Antrean Revisi & Panduan Redaksi -->
            <aside class="lg:col-span-4 flex flex-col gap-space-lg">
                <!-- Naskah Butuh Tindakan -->
                <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div class="flex items-center justify-between">
                        <h3 class="font-title-md text-title-md text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">pending_actions</span>
                            <span>Lanjutkan Menulis</span>
                        </h3>
                    </div>

                    <div class="flex flex-col gap-space-sm">
                        @forelse ($actionRequiredArticles as $item)
                            <a href="{{ route('writer.articles.edit', $item) }}"
                                class="p-3 rounded-lg bg-surface-container-low hover:bg-surface-container-highest border border-outline-variant/40 transition-colors flex flex-col gap-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-semibold px-2 py-0.5 rounded {{ in_array($item->status, ['revision_needed', 'rejected']) ? 'bg-error-container text-on-error-container' : 'bg-surface-container-lowest text-on-surface-variant' }}">
                                        {{ in_array($item->status, ['revision_needed', 'rejected']) ? 'Perlu Revisi' : 'Draf' }}
                                    </span>
                                    <span class="text-[11px] text-on-surface-variant">{{ $item->updated_at->diffForHumans() }}</span>
                                </div>
                                <p class="font-label-md text-label-md text-on-surface font-semibold line-clamp-1 mt-1">
                                    {{ $item->title }}
                                </p>
                            </a>
                        @empty
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                Tidak ada draf tertunda atau permintaan revisi dari editor.
                            </p>
                        @endforelse
                    </div>
                </div>

                <!-- Checklist Standar Jurnalistik Sekolah (Sesuai Dokumen SDLC) -->
                <div class="bg-surface-container-low border border-outline-variant/60 rounded-xl p-space-lg flex flex-col gap-space-sm">
                    <h3 class="font-title-md text-title-md text-on-surface flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">fact_check</span>
                        <span>Standar Publikasi Redaksi</span>
                    </h3>
                    <ul class="space-y-2 text-xs text-on-surface-variant mt-1">
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span>Gunakan kaidah penulisan <strong>5W + 1H</strong> pada paragraf pembuka (lead berita).</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span>Unggah gambar thumbnail utama dengan rasio lanskap <strong>16:9</strong> yang tajam dan tidak pecah.</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span>Pilih kategori dan minimal 2 tagar relevan (contoh: <code class="bg-surface-container-lowest px-1 rounded">#Prestasi</code>, <code class="bg-surface-container-lowest px-1 rounded">#OSIS</code>).</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-[16px] text-primary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span>Naskah berstatus <strong>Pending Review</strong> akan ditinjau Guru Pembina / Humas sebelum tayang.</span>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
