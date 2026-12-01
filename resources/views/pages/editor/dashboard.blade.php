@extends('layouts.editor')

@section('title', 'Dashboard Redaksi Editor - Portal Berita SMAN 1 Pare')

@section('content')
<div class="w-full min-h-screen bg-surface pb-space-xl">
    <!-- Header Konteks Editor -->
    <section class="w-full bg-surface-container-low border-b border-outline-variant/50 py-space-lg">
        <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter flex flex-col md:flex-row md:items-center justify-between gap-space-md">
            <div class="flex items-center gap-space-md">
                {{-- <div class="w-12 h-12 rounded-xl bg-secondary text-on-secondary flex items-center justify-center font-bold text-lg shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">editorial_calendar</span>
                </div> --}}
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold uppercase tracking-wider bg-primary text-on-primary">
                            Meja Redaksi &amp; Kurasi
                        </span>
                        <span class="text-xs text-on-surface-variant">{{ now()->translatedFormat('l, d F Y') }}</span>
                    </div>
                    <h1 class="font-headline-md text-headline-md text-on-surface tracking-tight mt-1">
                        Selamat Bertugas, {{ $user->name }}
                    </h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                        Tinjau naskah masuk dari jurnalis siswa, atur berita utama (Headline &amp; Breaking), dan moderasi komentar publik.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-space-sm shrink-0">
                <a href="{{ route('home') }}" target="_blank"
                    class="min-h-[42px] inline-flex items-center gap-1.5 bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant text-on-surface font-label-md text-label-md px-space-md py-2.5 rounded-lg transition-colors">
                    <span class="material-symbols-outlined text-[18px] text-secondary" aria-hidden="true">public</span>
                    <span>Lihat Portal</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline-flex">
                    @csrf
                    <button type="submit"
                        class="min-h-[42px] inline-flex items-center gap-1.5 bg-surface-container-lowest hover:bg-error-container/60 border border-outline-variant text-on-surface font-label-md text-label-md px-space-md py-2.5 rounded-lg transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-gutter-mobile lg:px-gutter pt-space-lg flex flex-col gap-space-lg">
        @if (session('status'))
            <div role="status" class="rounded-xl bg-secondary-fixed border border-secondary/50 px-4 py-3 text-sm text-on-secondary-fixed flex items-center gap-2">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        <!-- 1. Kartu Ringkasan Antrean Redaksi -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-space-md" aria-label="Ringkasan antrean redaksi">
            <div class="bg-surface-container-low border border-primary/50 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface">
                    <span class="font-label-sm text-label-sm">Antrean Review</span>
                    <span class="material-symbols-outlined text-[20px] text-primary" aria-hidden="true">pending_actions</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-surface mt-2">{{ $stats['pending'] }}</p>
                <span class="text-xs text-on-surface-variant mt-1">Menunggu persetujuan tayang</span>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface-variant">
                    <span class="font-label-sm text-label-sm">Sedang Direvisi</span>
                    <span class="material-symbols-outlined text-[20px] text-error" aria-hidden="true">assignment_return</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-surface mt-2">{{ $stats['revision'] }}</p>
                <span class="text-xs text-on-surface-variant mt-1">Dikembalikan ke jurnalis</span>
            </div>

            <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-surface-variant">
                    <span class="font-label-sm text-label-sm">Berita Terbit</span>
                    <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">newspaper</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-surface mt-2">{{ $stats['published'] }}</p>
                <span class="text-xs text-on-surface-variant mt-1">Tayang aktif di portal</span>
            </div>

            <div class="bg-secondary-fixed border border-secondary/40 rounded-xl p-space-md shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between text-on-secondary-fixed">
                    <span class="font-label-sm text-label-sm">Moderasi Komentar</span>
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">forum</span>
                </div>
                <p class="font-headline-lg text-headline-lg text-on-secondary-fixed mt-2">{{ $stats['comments'] }}</p>
                <span class="text-xs text-on-secondary-fixed-variant mt-1">Komentar menunggu tinjauan</span>
            </div>
        </section>

        <!-- 2. Grid Utama: Daftar Naskah & Panel Moderasi Komentar -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
            <!-- Kolom Kiri (8 Kolom): Antrean & Daftar Naskah -->
            <section class="lg:col-span-8 bg-surface-container-lowest border border-outline-variant/60 rounded-xl shadow-sm overflow-hidden">
                <div class="p-space-lg border-b border-outline-variant/50 flex flex-col gap-space-md">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="font-title-md text-title-md text-on-surface">Antrean &amp; Daftar Publikasi Berita</h2>
                            <p class="font-body-sm text-body-sm text-on-surface-variant">
                                Periksa kelayakan naskah berstatus Pending atau kelola sorotan berita yang sudah terbit.
                            </p>
                        </div>
                    </div>

                    <!-- Filter Status & Pencarian -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0">
                            @php
                                $currentStatus = request('status', 'all');
                                $tabs = [
                                    'all'       => 'Semua',
                                    'pending'   => 'Pending (' . $stats['pending'] . ')',
                                    'revision'  => 'Revisi (' . $stats['revision'] . ')',
                                    'published' => 'Tayang (' . $stats['published'] . ')',
                                ];
                            @endphp
                            @foreach ($tabs as $key => $label)
                                <a href="{{ route('editor.dashboard', array_merge(request()->except('page'), ['status' => $key])) }}"
                                    class="px-3 py-1.5 rounded-full text-xs font-semibold whitespace-nowrap transition-colors {{ $currentStatus === $key ? 'bg-primary text-on-primary' : 'bg-surface-container-low text-on-surface-variant hover:bg-surface-container-highest hover:text-on-surface' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>

                        <form action="{{ route('editor.dashboard') }}" method="GET" class="flex items-center gap-2">
                            @if (request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul berita..."
                                class="w-full sm:w-48 rounded-lg border border-outline-variant bg-surface-container-low px-3 py-1.5 text-xs text-on-surface placeholder:text-outline focus:outline-none focus:border-primary">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-surface-container-highest hover:bg-primary text-on-surface text-xs font-semibold transition-colors cursor-pointer">
                                Cari
                            </button>
                        </form>
                    </div>
                </div>

                @if ($articles->isEmpty())
                    <div class="p-space-xl text-center">
                        <span class="material-symbols-outlined text-[40px] text-secondary mb-2" aria-hidden="true">task_alt</span>
                        <p class="font-title-md text-title-md text-on-surface">Tidak ada naskah pada filter ini</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
                            Semua antrean tinjauan naskah sudah ditangani.
                        </p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-surface-container-low border-b border-outline-variant/50 text-[11px] font-semibold uppercase tracking-wider text-on-surface-variant">
                                    <th class="py-3.5 px-5">Artikel &amp; Penulis</th>
                                    <th class="py-3.5 px-4 text-center">Status</th>
                                    <th class="py-3.5 px-4 text-center">Sorotan</th>
                                    <th class="py-3.5 px-5 text-right">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant/40 text-sm">
                                @foreach ($articles as $article)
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
                                                        <span class="font-medium text-on-surface">
                                                            {{ $article->user->name ?? 'Jurnalis' }}
                                                        </span>
                                                        <span>•</span>
                                                        <span class="inline-flex items-center gap-1">
                                                            <span class="w-2 h-2 rounded-full" style="background-color: {{ $article->category->color_code ?? '#73a5ca' }}"></span>
                                                            {{ $article->category->name ?? 'Umum' }}
                                                        </span>
                                                        <span>•</span>
                                                        <span>{{ $article->updated_at->diffForHumans() }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="py-4 px-4 text-center whitespace-nowrap">
                                            @if ($article->status === 'published')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-secondary-fixed text-on-secondary-fixed">
                                                    Published
                                                </span>
                                            @elseif ($article->status === 'pending')
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-primary text-on-primary">
                                                    Pending Review
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-error-container text-on-error-container">
                                                    Revision Needed
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-4 px-4 text-center whitespace-nowrap">
                                            @if ($article->status === 'published')
                                                <form action="{{ route('editor.articles.flags', $article) }}" method="POST" class="inline-flex items-center gap-1">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" name="toggle_headline" value="1"
                                                        class="px-2 py-1 rounded text-[11px] font-semibold border transition-colors cursor-pointer {{ $article->is_headline ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container-highest' }}"
                                                        title="Jadikan Berita Utama (Headline)">
                                                        Headline
                                                    </button>
                                                    <button type="submit" name="toggle_breaking" value="1"
                                                        class="px-2 py-1 rounded text-[11px] font-semibold border transition-colors cursor-pointer {{ $article->is_breaking ? 'bg-error text-on-error border-error' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container-highest' }}"
                                                        title="Sematkan ke Kabar Penting / Breaking">
                                                        Breaking
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-xs text-outline">-</span>
                                            @endif
                                        </td>

                                        <td class="py-4 px-5 text-right whitespace-nowrap">
                                            <a href="{{ route('editor.articles.review', $article) }}"
                                                class="min-h-[36px] inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg font-semibold text-xs transition-colors {{ $article->status === 'pending' ? 'bg-primary hover:bg-primary-container text-on-primary' : 'bg-surface-container-lowest hover:bg-surface-container-highest border border-outline-variant text-on-surface' }}">
                                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">rate_review</span>
                                                <span>{{ $article->status === 'pending' ? 'Tinjau' : 'Sunting' }}</span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($articles->hasPages())
                        <div class="p-space-md border-t border-outline-variant/50">
                            {{ $articles->links() }}
                        </div>
                    @endif
                @endif
            </section>

            <!-- Kolom Kanan (4 Kolom): Panel Moderasi Komentar Pembaca -->
            <aside class="lg:col-span-4 flex flex-col gap-space-lg">
                <div class="bg-surface-container-lowest border border-outline-variant/60 rounded-xl p-space-lg shadow-sm flex flex-col gap-space-md">
                    <div class="flex items-center justify-between">
                        <h3 class="font-title-md text-title-md text-on-surface flex items-center gap-2">
                            <span class="material-symbols-outlined text-[20px] text-secondary" aria-hidden="true">mark_chat_unread</span>
                            <span>Moderasi Komentar</span>
                        </h3>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-surface-container-highest text-on-surface">
                            {{ $stats['comments'] }} Baru
                        </span>
                    </div>

                    <div class="flex flex-col gap-space-sm">
                        @forelse ($pendingComments as $comment)
                            <div class="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/50 flex flex-col gap-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label-md text-label-md text-on-surface font-semibold">
                                        {{ $comment->author_name }}
                                    </span>
                                    <span class="text-[11px] text-on-surface-variant">
                                        {{ $comment->created_at->diffForHumans() }}
                                    </span>
                                </div>

                                <p class="text-xs text-on-surface leading-relaxed">
                                    "{{ $comment->content }}"
                                </p>

                                @if ($comment->article)
                                    <p class="text-[11px] text-on-surface-variant line-clamp-1">
                                        Pada: <span class="font-medium text-on-surface">{{ $comment->article->title }}</span>
                                    </p>
                                @endif

                                <div class="pt-1 flex items-center justify-end gap-2">
                                    <form action="{{ route('editor.comments.destroy', $comment) }}" method="POST"
                                        onsubmit="return confirm('Tolak dan hapus komentar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-md text-xs font-semibold text-error hover:bg-error-container/70 transition-colors cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                    <form action="{{ route('editor.comments.approve', $comment) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1.5 rounded-md text-xs font-semibold bg-secondary-fixed hover:bg-secondary text-on-secondary-fixed transition-colors cursor-pointer">
                                            Setujui
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="p-4 rounded-lg bg-surface-container-low text-center">
                                <p class="font-body-sm text-body-sm text-on-surface-variant">
                                    Tidak ada komentar baru yang menunggu moderasi.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection